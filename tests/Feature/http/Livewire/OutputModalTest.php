<?php

namespace Tests\Feature\http\Livewire;

use App\Enums\RoleEnum;
use App\Enums\FundingBasisEnum;
use App\Livewire\OutputModal;
use App\Models\Output;
use App\Models\User;
use ErrorException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class OutputModalTest extends TestCase
{
    use RefreshDatabase;

    private User $clientOwner;

    public function setUp(): void
    {
        parent::setUp();

        // Run database seeder
        $this->seed();

        $this->clientOwner = User::findByRole(RoleEnum::CLIENT_OWNER)
            ->first();
    }

    public function test_can_see_the_output_modal(): void
    {
    	Livewire::test(OutputModal::class)
            ->assertSee('Output');
    }

    public function test_can_save_data(): void
    {
        $data = Output::factory()->make()->toArray();

        $this->actingAs($this->clientOwner);

        Livewire::test(OutputModal::class)
            ->set('form.name', $data['name'])
            ->set('form.funding_basis', $data['funding_basis'])
            ->set('form.reference_number', $data['reference_number'])
            ->set('form.location', $data['location'])
            ->set('form.target_sector', $data['target_sector'])
            ->call('save');

    	$this->assertDatabaseHas('outputs', [
    		'name' => $data['name'],
    		'funding_basis' => $data['funding_basis'],
    		'reference_number' => $data['reference_number'],
    		'location' => $data['location'],
    		'target_sector' => $data['target_sector']
    	]);
    }

    public function test_can_update_data(): void
    {
	    $output = Output::factory()->create(['created_by' => $this->clientOwner->id, 'organization_id' => $this->clientOwner->organization_id]);

	    $data = Output::factory()->make()->toArray();

	    $this->actingAs($this->clientOwner);

	    Livewire::test(OutputModal::class, ['output' => $output])
	        ->set('form.name', $data['name'])
	        ->set('form.funding_basis', $data['funding_basis'])
	        ->set('form.reference_number', $data['reference_number'])
	        ->set('form.location', $data['location'])
	        ->set('form.target_sector', $data['target_sector'])
	        ->call('save');

	    $updatedOutput = $output->refresh();

	    $this->assertDatabaseHas('outputs', [
	    	'id' => $output->id,
    		'name' => $data['name'],
    		'funding_basis' => $data['funding_basis'],
    		'reference_number' => $data['reference_number'],
    		'location' => $data['location'],
    		'target_sector' => $data['target_sector']
    	]);
	}

	public function test_cannot_update_output_for_different_organization()
    {
    	$data = Output::factory()->make()->toArray();

        // Create a new client owner with organization ID 2
        /** @var User $clientOwner */
        $clientOwner = User::factory()->create([
            'organization_id' => 2,
            'role' => RoleEnum::CLIENT_OWNER,
        ]);

        $output = Output::factory()->create(['created_by' => $this->clientOwner->id, 'organization_id' => $this->clientOwner->organization_id]);

        $this->actingAs($clientOwner);

	    Livewire::test(OutputModal::class, ['output' => $output])
	        ->set('form.name', $data['name'])
		    ->set('form.funding_basis', $data['funding_basis'])
		    ->set('form.reference_number', $data['reference_number'])
		    ->set('form.location', $data['location'])
		    ->set('form.target_sector', $data['target_sector'])
	        ->call('save')
            ->assertStatus(403);
    }

    public function test_validation_fails_with_empty_data(): void
    {
        $this->actingAs($this->clientOwner);

        Livewire::test(OutputModal::class)
            ->set('form.name', '')
            ->set('form.funding_basis', '')
            ->set('form.reference_number', '')
            ->set('form.location', '')
            ->set('form.target_sector', '')
            ->call('save')
            ->assertHasErrors([
                'form.name' => 'required',
                'form.funding_basis' => 'required',
                'form.reference_number' => 'required',
                'form.location' => 'required',
                'form.target_sector' => 'required',
            ]);
    }
}
