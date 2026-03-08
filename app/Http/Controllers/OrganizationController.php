<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Crypt;

class OrganizationController extends BaseController
{
    public function index()
    {
        $data = [
            'subtitle' => 'Organizacoes',
            'organizations' => Organization::orderBy('name', 'asc')->get(),
        ];

        return view('organization.index', $data);
    }

    public function createOrganization()
    {
        $data = [
            'subtitle' => 'Criar Organizacao',
        ];

        return view('organization.create', $data);
    }

    public function createSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:150',
            'slug' => 'required|min:3|max:150|unique:organizations,slug',
        ], [
            'name.required' => 'O nome da organizacao e obrigatorio.',
            'name.min' => 'O nome da organizacao deve ter no minimo 3 caracteres.',
            'name.max' => 'O nome da organizacao deve ter no maximo 150 caracteres.',
            'slug.required' => 'O slug da organizacao e obrigatorio.',
            'slug.min' => 'O slug da organizacao deve ter no minimo 3 caracteres.',
            'slug.max' => 'O slug da organizacao deve ter no maximo 150 caracteres.',
            'slug.unique' => 'Ja existe uma organizacao com este slug.',
        ]);

        $organization = new Organization();
        $organization->name = $request->name;
        $organization->slug = $request->slug;
        $organization->save();

        $data = [
            'subtitle' => 'Organizacao Criada',
            'message' => 'Organizacao criada com sucesso.',
            'id' => Crypt::encrypt($organization->id),
        ];

        return view('organization.success', $data);
    }

    public function organizationDetails($id)
    {
        try {
            $decryptedId = Crypt::decrypt($id);
        } catch (\Exception $e) {
            abort(404);
        }

        $organization = Organization::find($decryptedId);
        if (!$organization) {
            abort(404);
        }

        $data = [
            'subtitle' => 'Detalhes da Organizacao',
            'organization' => $organization,
        ];

        return view('organization.details', $data);
    }
}
