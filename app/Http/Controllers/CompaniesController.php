<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Repositories\CompaniesRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompaniesController extends Controller
{
    public function list(Request $request, CompaniesRepository $companiesRepository): array
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;
        $excludeAll = $request->boolean('exclude_all');

        $companies = $companiesRepository->search($term, $page);

        if (!$excludeAll) {
            $allOption = [
                ['id' => 0, 'text' => __('All')],
            ];
            $companies['results'] = array_merge($allOption, $companies['results']);
        }

        return $companies;
    }

    public function switch(int $companyId): RedirectResponse
    {
        $user = Auth::user();
        $user->setActiveCompanyId($companyId);
        $user->save();

        return redirect()->back();
    }
}