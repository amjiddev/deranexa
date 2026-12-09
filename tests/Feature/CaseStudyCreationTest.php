<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CaseStudyCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_case_study_create_form_renders(): void
    {
        $response = $this->get('/admin/case-studies/create');

        $response->assertStatus(200);
        $response->assertSee('Create Case Study');
    }

    public function test_case_study_can_be_created_with_required_fields(): void
    {
        $response = $this->post('/admin/case-studies', [
            'title' => 'Test Case Study',
            'description' => 'A short description',
            'content' => '<p>Full content</p>',
            'status' => 'active',
        ]);

        $response->assertRedirect('/admin/case-studies');
        $this->assertDatabaseHas('case_studies', [
            'title' => 'Test Case Study',
            'status' => 'active',
        ]);
    }
}
