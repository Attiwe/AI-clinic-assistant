<?php

use App\Models\ClinicMedicine;
use App\Models\ClinicSale;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->actingAs($this->doctor);
});

// ───────────────────────────────────────
// Medicine Index & CRUD
// ───────────────────────────────────────

test('doctor can view clinic medicines index', function () {
    ClinicMedicine::factory()->count(3)->create(['doctor_id' => $this->doctor->id]);

    $response = $this->get(route('clinic-medicines.index'));

    $response->assertOk()
        ->assertViewIs('clinic-medicines.index')
        ->assertViewHas('medicines');
});

test('doctor can view clinic medicines create page', function () {
    $response = $this->get(route('clinic-medicines.create'));

    $response->assertOk()
        ->assertViewIs('clinic-medicines.create');
});

test('doctor can view clinic medicines edit page', function () {
    $medicine = ClinicMedicine::factory()->create(['doctor_id' => $this->doctor->id]);

    $response = $this->get(route('clinic-medicines.edit', $medicine));

    $response->assertOk()
        ->assertViewIs('clinic-medicines.edit')
        ->assertViewHas('clinicMedicine');
});

test('doctor can add a new medicine', function () {
    $response = $this->post(route('clinic-medicines.store'), [
        'name' => 'باراسيتامول 500مجم',
        'barcode' => '6281058108015',
        'unit' => 'علبة',
        'purchase_price' => 10.50,
        'selling_price' => 18.00,
        'stock_quantity' => 100,
        'low_stock_threshold' => 10,
        'is_active' => true,
    ]);

    $response->assertRedirect(route('clinic-medicines.index'));

    $this->assertDatabaseHas('clinic_medicines', [
        'doctor_id' => $this->doctor->id,
        'name' => 'باراسيتامول 500مجم',
        'barcode' => '6281058108015',
        'stock_quantity' => 100,
    ]);
});

test('adding a medicine requires a name', function () {
    $response = $this->post(route('clinic-medicines.store'), [
        'unit' => 'علبة',
        'selling_price' => 10,
        'stock_quantity' => 50,
        'low_stock_threshold' => 5,
    ]);

    $response->assertSessionHasErrors('name');
});

test('doctor can update a medicine', function () {
    $medicine = ClinicMedicine::factory()->create(['doctor_id' => $this->doctor->id, 'selling_price' => 20]);

    $response = $this->put(route('clinic-medicines.update', $medicine), [
        'name' => $medicine->name,
        'unit' => $medicine->unit,
        'purchase_price' => $medicine->purchase_price,
        'selling_price' => 35.00,
        'stock_quantity' => 200,
        'low_stock_threshold' => 10,
        'is_active' => true,
    ]);

    $response->assertRedirect(route('clinic-medicines.index'));
    expect($medicine->fresh()->selling_price)->toBe('35.00');
});

test('doctor can delete their own medicine', function () {
    $medicine = ClinicMedicine::factory()->create(['doctor_id' => $this->doctor->id]);

    $this->delete(route('clinic-medicines.destroy', $medicine))
        ->assertRedirect(route('clinic-medicines.index'));

    $this->assertDatabaseMissing('clinic_medicines', ['id' => $medicine->id]);
});

test('doctor cannot delete another doctor\'s medicine (hidden by tenancy)', function () {
    $otherDoctor = Doctor::factory()->create();
    $medicine = ClinicMedicine::factory()->create(['doctor_id' => $otherDoctor->id]);

    // BelongsToDoctor global scope hides the record from another doctor, returning 404
    $this->delete(route('clinic-medicines.destroy', $medicine))
        ->assertNotFound();
});

// ───────────────────────────────────────
// AJAX Search & Barcode Lookup
// ───────────────────────────────────────

test('medicine search returns JSON results', function () {
    ClinicMedicine::factory()->create(['doctor_id' => $this->doctor->id, 'name' => 'باراسيتامول']);

    $response = $this->getJson(route('clinic-medicines.search', ['q' => 'باراسيتامول']));

    $response->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'باراسيتامول']);
});

test('barcode lookup returns found medicine', function () {
    $medicine = ClinicMedicine::factory()->create([
        'doctor_id' => $this->doctor->id,
        'barcode' => '6281058108015',
        'stock_quantity' => 50,
    ]);

    $response = $this->getJson(route('clinic-medicines.barcode', ['barcode' => '6281058108015']));

    $response->assertOk()->assertJson(['found' => true, 'id' => $medicine->id]);
});

test('barcode lookup returns not found for unknown barcode', function () {
    $response = $this->getJson(route('clinic-medicines.barcode', ['barcode' => 'UNKNOWN123']));

    $response->assertOk()->assertJson(['found' => false]);
});

// ───────────────────────────────────────
// Sales
// ───────────────────────────────────────

test('doctor can view the sales index', function () {
    $response = $this->get(route('clinic-sales.index'));
    $response->assertOk()->assertViewIs('clinic-sales.index');
});

test('doctor can create a sale and stock is deducted', function () {
    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $medicine = ClinicMedicine::factory()->create([
        'doctor_id' => $this->doctor->id,
        'selling_price' => 25.00,
        'stock_quantity' => 50,
    ]);

    $response = $this->post(route('clinic-sales.store'), [
        'patient_id' => $patient->id,
        'paid_amount' => 50.00,
        'discount' => 0,
        'items' => [
            [
                'medicine_id' => $medicine->id,
                'quantity' => 2,
                'unit_price' => 25.00,
            ],
        ],
    ]);

    $sale = ClinicSale::where('doctor_id', $this->doctor->id)->latest()->first();

    $response->assertRedirect(route('clinic-sales.show', $sale));
    expect($sale->total_amount)->toBe('50.00');
    expect($medicine->fresh()->stock_quantity)->toBe(48);
});

test('sale fails if stock is insufficient', function () {
    $medicine = ClinicMedicine::factory()->create([
        'doctor_id' => $this->doctor->id,
        'selling_price' => 25.00,
        'stock_quantity' => 1,
    ]);

    $response = $this->post(route('clinic-sales.store'), [
        'paid_amount' => 50.00,
        'items' => [
            ['medicine_id' => $medicine->id, 'quantity' => 5, 'unit_price' => 25.00],
        ],
    ]);

    $response->assertSessionHasErrors('items');
    expect($medicine->fresh()->stock_quantity)->toBe(1); // unchanged
});

test('sale invoice number is auto-generated and unique', function () {
    $medicine = ClinicMedicine::factory()->create(['doctor_id' => $this->doctor->id, 'stock_quantity' => 100]);

    $this->post(route('clinic-sales.store'), [
        'paid_amount' => 10,
        'items' => [['medicine_id' => $medicine->id, 'quantity' => 1, 'unit_price' => 10]],
    ]);
    $this->post(route('clinic-sales.store'), [
        'paid_amount' => 10,
        'items' => [['medicine_id' => $medicine->id, 'quantity' => 1, 'unit_price' => 10]],
    ]);

    $invoiceNumbers = ClinicSale::where('doctor_id', $this->doctor->id)->pluck('invoice_number');
    expect($invoiceNumbers->unique()->count())->toBe(2);
});

test('doctor can view their own sale invoice', function () {
    $medicine = ClinicMedicine::factory()->create(['doctor_id' => $this->doctor->id, 'stock_quantity' => 50]);
    $this->post(route('clinic-sales.store'), [
        'paid_amount' => 25,
        'items' => [['medicine_id' => $medicine->id, 'quantity' => 1, 'unit_price' => 25]],
    ]);

    $sale = ClinicSale::where('doctor_id', $this->doctor->id)->first();

    $this->get(route('clinic-sales.show', $sale))
        ->assertOk()
        ->assertViewIs('clinic-sales.show');
});

test('clinic medicines list is paginated by 8', function () {
    ClinicMedicine::factory()->count(10)->create(['doctor_id' => $this->doctor->id]);

    $response = $this->get(route('clinic-medicines.index'));

    $response->assertOk();
    $medicines = $response->viewData('medicines');
    expect($medicines->perPage())->toBe(8);
    expect($medicines->count())->toBe(8);
    expect($medicines->total())->toBe(10);
});

test('clinic sales list is paginated by 8', function () {
    $medicine = ClinicMedicine::factory()->create(['doctor_id' => $this->doctor->id, 'stock_quantity' => 100]);

    for ($i = 0; $i < 10; $i++) {
        $this->post(route('clinic-sales.store'), [
            'paid_amount' => 10,
            'items' => [['medicine_id' => $medicine->id, 'quantity' => 1, 'unit_price' => 10]],
        ]);
    }

    $response = $this->get(route('clinic-sales.index', ['period' => 'all']));

    $response->assertOk();
    $sales = $response->viewData('sales');
    expect($sales->perPage())->toBe(8);
    expect($sales->count())->toBe(8);
    expect($sales->total())->toBe(10);
});

test('doctor can view edit sale page', function () {
    $medicine = ClinicMedicine::factory()->create(['doctor_id' => $this->doctor->id, 'stock_quantity' => 50]);
    $this->post(route('clinic-sales.store'), [
        'paid_amount' => 25,
        'items' => [['medicine_id' => $medicine->id, 'quantity' => 5, 'unit_price' => 25]],
    ]);

    $sale = ClinicSale::where('doctor_id', $this->doctor->id)->first();

    $response = $this->get(route('clinic-sales.edit', $sale));

    $response->assertOk()
        ->assertViewIs('clinic-sales.edit')
        ->assertViewHas('clinicSale')
        ->assertViewHas('patients')
        ->assertViewHas('saleItems');
});

test('doctor can update sale and stocks are adjusted correctly', function () {
    $medicine = ClinicMedicine::factory()->create(['doctor_id' => $this->doctor->id, 'stock_quantity' => 50]);
    $this->post(route('clinic-sales.store'), [
        'paid_amount' => 100,
        'items' => [['medicine_id' => $medicine->id, 'quantity' => 10, 'unit_price' => 20]],
    ]);

    $sale = ClinicSale::where('doctor_id', $this->doctor->id)->first();
    expect($medicine->fresh()->stock_quantity)->toBe(40);

    // Update quantity of same medicine from 10 to 15 (should deduct another 5)
    $response = $this->put(route('clinic-sales.update', $sale), [
        'paid_amount' => 300,
        'discount' => 0,
        'items' => [['medicine_id' => $medicine->id, 'quantity' => 15, 'unit_price' => 20]],
    ]);

    $response->assertRedirect(route('clinic-sales.show', $sale));
    expect($sale->fresh()->total_amount)->toBe('300.00');
    expect($medicine->fresh()->stock_quantity)->toBe(35);
});

test('doctor can update sale with a new medicine', function () {
    $medA = ClinicMedicine::factory()->create(['doctor_id' => $this->doctor->id, 'stock_quantity' => 50]);
    $medB = ClinicMedicine::factory()->create(['doctor_id' => $this->doctor->id, 'stock_quantity' => 30]);

    $this->post(route('clinic-sales.store'), [
        'paid_amount' => 200,
        'items' => [['medicine_id' => $medA->id, 'quantity' => 10, 'unit_price' => 20]],
    ]);

    $sale = ClinicSale::where('doctor_id', $this->doctor->id)->first();
    expect($medA->fresh()->stock_quantity)->toBe(40);
    expect($medB->fresh()->stock_quantity)->toBe(30);

    // Update: change medA qty to 5, add medB with qty 10
    $response = $this->put(route('clinic-sales.update', $sale), [
        'paid_amount' => 200,
        'items' => [
            ['medicine_id' => $medA->id, 'quantity' => 5, 'unit_price' => 20],
            ['medicine_id' => $medB->id, 'quantity' => 10, 'unit_price' => 10],
        ],
    ]);

    $response->assertRedirect(route('clinic-sales.show', $sale));
    expect($medA->fresh()->stock_quantity)->toBe(45); // 10 restored, 5 deducted
    expect($medB->fresh()->stock_quantity)->toBe(20); // 10 deducted
});

test('doctor can delete sale and stocks are restored', function () {
    $medicine = ClinicMedicine::factory()->create(['doctor_id' => $this->doctor->id, 'stock_quantity' => 50]);
    $this->post(route('clinic-sales.store'), [
        'paid_amount' => 200,
        'items' => [['medicine_id' => $medicine->id, 'quantity' => 10, 'unit_price' => 20]],
    ]);

    $sale = ClinicSale::where('doctor_id', $this->doctor->id)->first();
    expect($medicine->fresh()->stock_quantity)->toBe(40);

    $response = $this->delete(route('clinic-sales.destroy', $sale));

    $response->assertRedirect(route('clinic-sales.index'));
    $this->assertDatabaseMissing('clinic_sales', ['id' => $sale->id]);
    expect($medicine->fresh()->stock_quantity)->toBe(50); // restored
});

test('doctor cannot edit or delete sale of another doctor (hidden by tenancy)', function () {
    $otherDoctor = Doctor::factory()->create();
    $medicine = ClinicMedicine::factory()->create(['doctor_id' => $otherDoctor->id, 'stock_quantity' => 50]);

    // Create a sale for the other doctor using a separate request or direct creation
    $sale = ClinicSale::create([
        'doctor_id' => $otherDoctor->id,
        'total_amount' => 100,
        'paid_amount' => 100,
        'sold_at' => now(),
    ]);

    // Access by authenticated doctor should return 404 due to BelongsToDoctor tenancy scope
    $this->get(route('clinic-sales.edit', $sale))->assertNotFound();
    $this->put(route('clinic-sales.update', $sale), ['paid_amount' => 100])->assertNotFound();
    $this->delete(route('clinic-sales.destroy', $sale))->assertNotFound();
});
