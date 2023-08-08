<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

class CreateRoles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $role1=Role::create(['name'=>'admin']);
        $role2=Role::create(['name'=>'investigador']);
        $role3=Role::create(['name'=>'comite']);
        $user1=User::find(821);
        $user1=User::find(2672);
        $user2=User::find(3);
        $user3=User::find(2);

        $user1->assignRole($role1);
        $user2->assignRole($role2);
        $user3->assignRole($role3);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
}
