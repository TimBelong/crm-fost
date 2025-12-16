<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exports\MonthlyOrdersExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
use Exception;

class PlanningSystemExportController extends Controller
{
    /**
     * Generate monthly export for specified month/year
     */
    public function generateMonthlyExport(Request $request): BinaryFileResponse|JsonResponse
    {
        try {
            // Check permission
            if (!Gate::allows('admin.export')) {
                return response()->json([
                    'success' => false,
                    'message' => __('You do not have permission to export data.')
                ], 403);
            }
            
            // Get month and year from request, default to September 2025
            $month = (int) $request->get('month', 9);
            $year = (int) $request->get('year', 2025);
            
            // Validate month and year
            if ($month < 1 || $month > 12) {
                return response()->json([
                    'success' => false,
                    'message' => __('Invalid month. Must be between 1 and 12.')
                ], 400);
            }
            
            if ($year < 2020 || $year > 2030) {
                return response()->json([
                    'success' => false,
                    'message' => __('Invalid year. Must be between 2020 and 2030.')
                ], 400);
            }
            
            // Generate filename with month name
            $monthName = Carbon::create($year, $month, 1)->format('F');
            $filename = "{$monthName}_{$year}_Orders_Export_" . Carbon::now()->format('Y-m-d_His') . '.xlsx';
            
            return Excel::download(
                new MonthlyOrdersExport($month, $year), 
                $filename
            );
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('Error generating export: ') . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Run the BulkShiftSeeder to populate test data
     */
    public function runSeeder(): JsonResponse
    {
        try {
            // Check permission
            if (!Gate::allows('admin.export')) {
                return response()->json([
                    'success' => false,
                    'message' => __('You do not have permission to run seeder.')
                ], 403);
            }
            
            // Run the seeder
            Artisan::call('db:seed', [
                '--class' => 'BulkShiftSeeder'
            ]);
            
            $output = Artisan::output();
            
            return response()->json([
                'success' => true,
                'message' => __('Seeder executed successfully.'),
                'output' => $output
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('Error running seeder: ') . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Run seeder and then generate export for specified month/year
     */
    public function seedAndExport(Request $request): BinaryFileResponse|JsonResponse
    {
        try {
            // Check permission
            if (!Gate::allows('admin.export')) {
                return response()->json([
                    'success' => false,
                    'message' => __('You do not have permission to export data.')
                ], 403);
            }
            
            // Get month and year from request, default to September 2025
            $month = (int) $request->get('month', 9);
            $year = (int) $request->get('year', 2025);
            
            // Validate month and year
            if ($month < 1 || $month > 12) {
                return response()->json([
                    'success' => false,
                    'message' => __('Invalid month. Must be between 1 and 12.')
                ], 400);
            }
            
            if ($year < 2020 || $year > 2030) {
                return response()->json([
                    'success' => false,
                    'message' => __('Invalid year. Must be between 2020 and 2030.')
                ], 400);
            }
            
            // Run the seeder
            Artisan::call('db:seed', [
                '--class' => 'BulkShiftSeeder'
            ]);
            
            // Generate filename with month name
            $monthName = Carbon::create($year, $month, 1)->format('F');
            $filename = "{$monthName}_{$year}_Orders_Export_" . Carbon::now()->format('Y-m-d_His') . '.xlsx';
            
            return Excel::download(
                new MonthlyOrdersExport($month, $year), 
                $filename
            );
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('Error: ') . $e->getMessage()
            ], 500);
        }
    }
}
