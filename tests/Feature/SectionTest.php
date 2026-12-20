<?php

namespace Tests\Feature;

use App\Models\Section;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SectionTest extends TestCase
{
    use RefreshDatabase;

    private function sectionWithFlute(): Section
    {
        $section = Section::create(['name' => 'Woodwind']);
        $section->instruments()->create(['code' => 'FL-02', 'name' => 'Flute', 'condition' => 'Good']);

        return $section;
    }

    public function test_a_section_can_be_added(): void
    {
        $this->get('/sections')->assertOk()->assertSee('No sections yet');
        $this->get('/sections/create')->assertOk();

        $this->post('/sections', ['name' => 'Keyboard'])->assertSessionHasNoErrors();

        $this->get('/sections')->assertOk()->assertSee('Keyboard');
    }

    public function test_two_sections_cannot_share_a_name(): void
    {
        Section::create(['name' => 'Brass']);

        $this->post('/sections', ['name' => 'Brass'])->assertSessionHasErrors('name');

        $this->assertDatabaseCount('sections', 1);
    }

    public function test_a_section_page_lists_only_its_own_instruments(): void
    {
        $section = $this->sectionWithFlute();
        Section::create(['name' => 'Brass'])
            ->instruments()->create(['code' => 'TP-02', 'name' => 'Trumpet', 'condition' => 'Good']);

        $this->get("/sections/{$section->id}")->assertOk()->assertSee('FL-02')->assertDontSee('TP-02');
    }

    public function test_renaming_a_section_updates_its_instruments(): void
    {
        $section = $this->sectionWithFlute();

        $this->get("/sections/{$section->id}/edit")->assertOk()->assertSee('Woodwind');
        $this->put("/sections/{$section->id}", ['name' => 'Winds'])->assertSessionHasNoErrors();

        $this->get('/instruments')->assertSee('Winds')->assertDontSee('Woodwind');
    }

    public function test_a_section_with_instruments_cannot_be_deleted(): void
    {
        $section = $this->sectionWithFlute();

        $this->delete("/sections/{$section->id}")->assertSessionHas('error');

        $this->assertModelExists($section);
    }

    public function test_an_empty_section_can_be_deleted(): void
    {
        $section = Section::create(['name' => 'Keyboard']);

        $this->delete("/sections/{$section->id}")->assertRedirect(route('sections.index'));

        $this->assertModelMissing($section);
    }
}
