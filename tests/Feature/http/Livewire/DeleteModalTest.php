<?php

namespace Tests\Feature\http\Livewire;

use App\Enums\RoleEnum;
use App\Livewire\DeleteModal;
use App\Models\Output;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;


class DeleteModalTest extends TestCase
{
	use RefreshDatabase;

    private User $clientOwner;

    private array $models;

    public function setUp(): void
    {
        parent::setUp();

        // Run database seeder
        $this->seed();

        $this->clientOwner = User::findByRole(RoleEnum::CLIENT_OWNER)
            ->first();

	  	$this->models = [
	   		'Output' => Output::factory()->create(['created_by' => $this->clientOwner->id, 'organization_id' => $this->clientOwner->organization_id]),
	   		'User' => User::factory()->create(),
	   	];
    }

    public function test_can_delete_models(): void
    {
    	$this->actingAs($this->clientOwner);

    	foreach ($this->models as $model => $modelInstance) {
	        Livewire::test(DeleteModal::class, ['model' => $model])
	            ->set('id', $modelInstance->id)
	            ->call('delete');

	        $this->assertNull(DB::table($modelInstance->getTable())->find($modelInstance->id));
    	}
    }
}
