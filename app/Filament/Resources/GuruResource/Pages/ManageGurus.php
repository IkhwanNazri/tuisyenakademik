<?php

namespace App\Filament\Resources\GuruResource\Pages;

use App\Filament\Resources\GuruResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageGurus extends ManageRecords
{
    protected static string $resource = GuruResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->mutateFormDataUsing(function (array $data): array {
                    // Cipta akaun user untuk login
                    $user = \App\Models\User::create([
                        'name' => $data['nama'],
                        'email' => $data['email'],
                        'password' => bcrypt($data['password']),
                        'role' => 'guru',
                    ]);

                    // Simpan user_id ke dalam data guru
                    $data['user_id'] = $user->id;
                    $data['emel'] = $data['email']; // simpan juga dalam table guru sebagai backup
                    
                    return $data;
                }),
        ];
    }
}
