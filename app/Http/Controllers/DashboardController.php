<?php

namespace App\Http\Controllers;

use App\Actions\Assessment\BuildDashboardData;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Throwable;

class DashboardController extends Controller
{
    public function __invoke(Request $request, BuildDashboardData $buildDashboard): View|Response|JsonResponse
    {
        $role = (string) $request->session()->get('user_role');
        $principal = (array) $request->session()->get($role, []);

        $rawPeriode = $request->query('periode');
        $requestedYear = is_numeric($rawPeriode) ? (int) $rawPeriode : null;

        try {
            $data = $buildDashboard->handle(
                $role,
                $principal,
                $request->query('kwarran'),
                (string) $request->query('cform', 'dashboard'),
                $request->query('cmode'),
                $requestedYear,
            );
        } catch (AuthorizationException $exception) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $exception->getMessage()], 403);
            }
            abort(403, $exception->getMessage());
        } catch (Throwable $exception) {
            report($exception);
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Data penilaian tidak dapat dimuat.'], 500);
            }

            return response()->view('errors.sauran-unavailable', status: 503);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $data,
            ], 200, [
                'Cache-Control' => 'no-cache, private, no-store, must-revalidate',
                'Pragma' => 'no-cache',
            ]);
        }

        return view('desk', $data);
    }
}
