<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RolesExport implements FromCollection, WithHeadings
{
    protected Collection $roles;

    /**
     * Crée une nouvelle instance de RolesExport.
     *
     * @param Collection $roles
     */
    public function __construct(Collection $roles)
    {
        $this->roles = $roles;
    }

    /**
     * Retourne la collection de données à exporter.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->roles->map(function ($role) {
            return [
                'ID' => $role->id,
                'Nom' => $role->name,
                'Permissions' => $role->permissions->pluck('name')->implode(', '),
                'Utilisateurs' => $role->users->count(),
                'Créé le' => $role->created_at?->format('Y-m-d H:i:s'),
            ];
        });
    }

    /**
     * Définit les en-têtes du fichier Excel.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nom',
            'Permissions',
            'Utilisateurs',
            'Créé le',
        ];
    }
}