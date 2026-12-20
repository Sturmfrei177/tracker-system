<?php

namespace Tests\Feature;

use App\Models\Instrument;
use App\Models\Section;
use Database\Seeders\InstrumentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstrumentTest extends TestCase
{
    use RefreshDatabase;

    private function details(array $changes = []): array
    {
        return array_merge([
            'code' => 'FL-02',
            'name' => 'Flute',
            'section_id' => Section::firstOrCreate(['name' => 'Woodwind'])->id,
            'brand' => 'Yamaha',
            'condition' => 'Good',
        ], $changes);
    }

    public function test_the_list_shows_saved_instruments(): void
    {
        $this->get('/instruments')->assertOk()->assertSee('No instruments yet');

        Instrument::create($this->details());

        $this->get('/instruments')->assertOk()->assertSee('FL-02')->assertSee('Woodwind');
    }

    public function test_an_instrument_can_be_added(): void
    {
        $this->get('/instruments/create')->assertOk();

        $this->post('/instruments', $this->details())
            ->assertRedirect(route('instruments.show', Instrument::first()));

        $this->assertDatabaseHas('instruments', $this->details());
    }

    public function test_bad_details_are_rejected(): void
    {
        $this->post('/instruments', $this->details(['code' => '', 'name' => '', 'section_id' => 999, 'condition' => 'Lost']))
            ->assertSessionHasErrors(['code', 'name', 'section_id', 'condition']);

        $this->assertDatabaseCount('instruments', 0);
    }

    public function test_two_instruments_cannot_share_a_code(): void
    {
        Instrument::create($this->details());

        $this->post('/instruments', $this->details(['name' => 'Piccolo']))->assertSessionHasErrors('code');

        $this->assertDatabaseCount('instruments', 1);
    }

    public function test_an_instrument_can_be_edited_and_keep_its_code(): void
    {
        $instrument = Instrument::create($this->details());

        $this->get("/instruments/{$instrument->id}/edit")->assertOk()->assertSee('FL-02');

        $this->put("/instruments/{$instrument->id}", $this->details(['condition' => 'Needs repair']))
            ->assertSessionHasNoErrors();

        $this->assertSame('Needs repair', $instrument->fresh()->condition);
    }

    public function test_an_instrument_can_be_deleted(): void
    {
        $instrument = Instrument::create($this->details());

        $this->delete("/instruments/{$instrument->id}")->assertRedirect(route('instruments.index'));

        $this->assertModelMissing($instrument);
        $this->get("/instruments/{$instrument->id}")->assertNotFound();
    }

    public function test_typed_html_is_shown_as_plain_text(): void
    {
        $instrument = Instrument::create($this->details(['name' => '<script>alert(1)</script>']));

        $this->get("/instruments/{$instrument->id}")->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_the_sample_data_can_be_loaded_twice_without_copies(): void
    {
        $this->seed(InstrumentSeeder::class);
        $this->seed(InstrumentSeeder::class);

        $this->assertDatabaseCount('instruments', 4);
        $this->assertDatabaseCount('sections', 4);
    }
}
