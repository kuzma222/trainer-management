<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\User;
use App\Models\Role;
use App\Models\Trainer;
use App\Models\TimeLog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Permissions
        $permissionNames = [
            // Dashboard
            'view_dashboard',

            // Trainers
            'view_trainers',
            'create_trainer',
            'edit_trainer',
            'delete_trainer',

            // Roles
            'view_roles',
            'create_role',
            'edit_role',
            'delete_role',

            // Permissions
            'view_permissions',
            'create_permission',
            'edit_permission',
            'delete_permission',

            // Time logs
            'view_logs',
            'create_time_log',
            'edit_time_log',
            'delete_time_log',
        ];

        $permissions = [];
        foreach ($permissionNames as $name) {
            $permissions[$name] = Permission::firstOrCreate(['name' => $name]);
        }

        // Roles
        $roles = [];
        foreach (['Admin', 'Manager', 'Trainer'] as $roleName) {
            $roles[$roleName] = Role::firstOrCreate(['name' => $roleName]);
        }

        // Permission sets per role
        $rolesPermissions = [
            'Admin' => $permissionNames,
            'Manager' => [
                'view_dashboard',
                'view_trainers',
                'create_trainer',
                'edit_trainer',
                'view_logs',
                'create_time_log',
                'edit_time_log',
            ],
            'Trainer' => [
                'view_dashboard',
                'view_trainers',
                'view_logs',
                'create_time_log',
                'edit_time_log',
            ],
        ];

        foreach ($rolesPermissions as $roleName => $permissionList) {
            $role = $roles[$roleName];
            $role->permissions()->sync(array_map(fn ($p) => $permissions[$p]->id, $permissionList));
        }

        // Users (login: password=password)
        foreach ([
            'admin@example.com' => [$roles['Admin']->id, 'Admin User'],
            'manager@example.com' => [$roles['Manager']->id, 'Manager User'],
            'trainer@example.com' => [$roles['Trainer']->id, 'Trainer User'],
        ] as $email => [$roleId, $name]) {
            $user = User::where('email', $email)->first();

            if (! $user) {
                $user = User::factory()->create([
                    'name' => $name,
                    'email' => $email,
                ]);
            }

            if (! $user->password) {
                $user->password = Hash::make('password');
                $user->save();
            }

            $user->roles()->sync([$roleId]);
        }

        // Trainers (domain entity)
        $trainerEntities = [];
        for ($i = 1; $i <= 18; $i++) {
            $role = match (true) {
                $i % 3 === 0 => $roles['Manager'],
                $i % 3 === 1 => $roles['Trainer'],
                default => $roles['Manager'],
            };

            $trainerEntities[] = Trainer::create([
                'name' => "Trainer {$i}",
                'email' => "trainer{$i}@example.com",
                'phone' => '+380' . str_pad((string) (900000000 + $i), 9, '0', STR_PAD_LEFT),
                'status' => ($i % 5 === 0) ? 'inactive' : 'active',
                'role_id' => $role->id,
            ]);
        }

        // Time logs
        foreach ($trainerEntities as $trainer) {
            for ($j = 0; $j < 5; $j++) {
                $daysAgo = random_int(0, 30);
                $date = now()->subDays($daysAgo)->toDateString();

                $startMinutes = random_int(8 * 60, 12 * 60);
                $durationMinutes = random_int(60, 5 * 60);
                $endMinutes = min($startMinutes + $durationMinutes, 18 * 60);

                // Ensure end > start
                if ($endMinutes <= $startMinutes) {
                    $endMinutes = min($startMinutes + 30, 18 * 60);
                }

                $start = sprintf('%02d:%02d', intdiv($startMinutes, 60), $startMinutes % 60);
                $end = sprintf('%02d:%02d', intdiv($endMinutes, 60), $endMinutes % 60);

                $trainer->timeLogs()->create([
                    'date' => $date,
                    'start_time' => $start,
                    'end_time' => $end,
                    'notes' => "Session #{$j} for {$trainer->name}",
                ]);
            }
        }
    }
}
