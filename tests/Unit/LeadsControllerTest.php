<?php

namespace Tests\Feature;

use App\Models\Leads;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadsControllerTest extends TestCase
{
    use RefreshDatabase; // Reset DB for each test

    /** @test */
    public function it_stores_a_lead_without_children()
    {
        $data = [
            'name' => 'John Doe',
            'phone' => '1234567890',
            'organization' => 'Acme Inc',
        ];

        $response = $this->post(route('homePage.store'), $data);

        // Assert database has the lead
        $this->assertDatabaseHas('leads', [
            'name' => 'John Doe',
            'phone' => '1234567890',
            'organization' => 'Acme Inc',
        ]);

        // Assert redirect
        $response->assertRedirect(route('homePage'));

        // Assert flash message
        $response->assertSessionHas('success', 'Thank You, your entry has been successfully submitted.');
    }

    /** @test */
    public function it_stores_a_lead_with_children()
    {
        $data = [
            'name' => 'Jane Smith',
            'phone' => '0987654321',
            'organization' => 'Beta Corp',
            'children' => [
                [
                    'name' => 'Child One',
                    'gender' => 'male',
                    'age' => 10,
                    'married' => false,
                ],
                [
                    'name' => 'Child Two',
                    'gender' => 'female',
                    'age' => 30,
                    'married' => true,
                    'spouse_name' => 'Spouse Name',
                    'spouse_age' => 32,
                ]
            ]
        ];

        $response = $this->post(route('homePage.store'), $data);

        $this->assertDatabaseHas('leads', [
            'name' => 'Jane Smith',
            'phone' => '0987654321',
            'organization' => 'Beta Corp',
        ]);

        // If you have a children table, also check that
        foreach ($data['children'] as $child) {
            $this->assertDatabaseHas('children', [
                'name' => $child['name'],
            ]);
        }

        $response->assertRedirect(route('homePage'));
        $response->assertSessionHas('success', 'Thank You, your entry has been successfully submitted.');
    }

    /** @test */
    public function it_fails_validation_when_required_fields_are_missing()
    {
        $response = $this->post(route('homePage.store'), []);

        $response->assertSessionHasErrors(['name', 'phone']);
    }
}
