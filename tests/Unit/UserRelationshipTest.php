<?php

namespace Tests\Unit;

use App\Models\TinyHouse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRelationshipTest extends TestCase
{
    use RefreshDatabase; // Her testten sonra veritabanını sıfırlar

    /**
     * A basic unit test example.
     */
    public function test_owner_can_have_tiny_houses(): void
    {
        // 1. Hazırlık (Arrange)
        // 'owner' rolünde bir kullanıcı ve ona ait bir ev oluştur.
        $owner = User::factory()->create(['role' => 'owner']);
        $tinyHouse = TinyHouse::factory()->create(['owner_id' => $owner->id]);

        // 2. Eylem (Act)
        // Kullanıcının evlerini ilişkiden çek.
        $houses = $owner->tinyHouses;

        // 3. Doğrulama (Assert)
        // Ev sayısının 1 olduğunu ve evin doğru kullanıcıya ait olduğunu doğrula.
        $this->assertCount(1, $houses);
        $this->assertInstanceOf(TinyHouse::class, $houses->first());
        $this->assertEquals($tinyHouse->id, $houses->first()->id);
    }
} 