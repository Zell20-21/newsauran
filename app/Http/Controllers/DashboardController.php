<?php

namespace App\Http\Controllers;

use App\Actions\Assessment\BuildDashboardData;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class DashboardController extends Controller
{
    public function __invoke(Request $request, BuildDashboardData $buildDashboard): View|Response|JsonResponse|RedirectResponse
    {
        $role = (string) $request->session()->get('user_role');
        $principal = (array) $request->session()->get($role, []);

        if ($request->expectsJson() && ($invalidResponse = $this->guardJsonQueryParameters($request))) {
            return $invalidResponse;
        }

        $rawPeriode = $request->query('periode');
        $requestedYear = (is_scalar($rawPeriode) && preg_match('/\A\d{4}\z/', (string) $rawPeriode) === 1 && (int) $rawPeriode >= 2000)
            ? (int) $rawPeriode
            : null;
        $rawKwarran = $request->query('kwarran');
        $safeKwarran = is_string($rawKwarran) && mb_strlen($rawKwarran) <= 100 ? $rawKwarran : null;
        $rawForm = $request->query('cform');
        $safeForm = is_string($rawForm) && in_array($rawForm, ['dashboard', 'entry_eviden'], true) ? $rawForm : 'dashboard';
        $rawMode = $request->query('cmode');
        $safeMode = is_string($rawMode) && in_array($rawMode, ['2026_self', '2026_final'], true) ? $rawMode : null;

        try {
            $data = $buildDashboard->handle(
                $role,
                $principal,
                $safeKwarran,
                $safeForm,
                $safeMode,
                $requestedYear,
            );
        } catch (AuthorizationException $exception) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $exception->getMessage()], 403);
            }
            abort(403, $exception->getMessage());
        } catch (NotFoundHttpException $exception) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $exception->getMessage()], 404);
            }
            abort(404, $exception->getMessage());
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

    private function guardJsonQueryParameters(Request $request): ?JsonResponse
    {
        $cform = $request->query('cform');
        if ($cform !== null && (! is_string($cform) || ! in_array($cform, ['dashboard', 'entry_eviden'], true))) {
            return response()->json(['success' => false, 'message' => 'Parameter tampilan halaman (cform) tidak valid.'], 422);
        }

        $cmode = $request->query('cmode');
        if ($cmode !== null && (! is_string($cmode) || ! in_array($cmode, ['2026_self', '2026_final'], true))) {
            return response()->json(['success' => false, 'message' => 'Parameter mode penilaian (cmode) tidak valid.'], 422);
        }

        $periode = $request->query('periode');
        if ($periode !== null && $periode !== '') {
            if (! is_scalar($periode) || preg_match('/\A\d{4}\z/', (string) $periode) !== 1 || (int) $periode < 2000) {
                return response()->json(['success' => false, 'message' => 'Parameter tahun periode tidak valid.'], 422);
            }
        }

        $kwarran = $request->query('kwarran');
        if ($kwarran !== null && (! is_string($kwarran) || mb_strlen($kwarran) > 100)) {
            return response()->json(['success' => false, 'message' => 'Parameter Kwartir Ranting tidak valid.'], 422);
        }

        return null;
    }
}
