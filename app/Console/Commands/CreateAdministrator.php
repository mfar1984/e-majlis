<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\Staff;
use App\Support\Audit;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

use function Laravel\Prompts\text;

#[Signature('admin:create {--name= : Nama Administrator} {--email= : E-mel untuk log masuk}')]
#[Description('Daftarkan Administrator, atau pulihkan akses jika terlupa kata laluan')]
class CreateAdministrator extends Command
{
    public function handle(): int
    {
        $data = [
            'name' => $this->option('name') ?? text('Nama', required: true),
            'email' => Str::lower($this->option('email') ?? text('E-mel', required: true)),
        ];

        $validator = Validator::make($data, ['name' => ['required', 'max:80'], 'email' => ['required', 'email', 'max:255']]);

        if ($validator->fails()) {
            $this->components->error($validator->errors()->first());

            return self::FAILURE;
        }

        $staff = Staff::query()->firstOrNew(['email' => $data['email']]);
        $isNew = ! $staff->exists;
        $staff->name = $data['name'];
        $staff->role()->associate(Role::administrator());

        if (! $isNew) {
            $staff->status = $staff->password ? Staff::ACTIVE : Staff::INVITED;
        }

        // Kata laluan ditetapkan melalui pautan, jadi ia tidak tersimpan dalam sejarah terminal.
        $url = $staff->issueLink();
        Audit::security($isNew ? 'administrator_created' : 'administrator_restored', $staff->name);

        $this->components->info($isNew ? 'Administrator didaftarkan.' : 'Akses Administrator dipulihkan.');
        $this->line('  Buka pautan ini untuk menetapkan kata laluan (sah '.config('admin.invitation_days').' hari, sekali guna):');
        $this->newLine();
        $this->line("  $url");
        $this->newLine();

        return self::SUCCESS;
    }
}
