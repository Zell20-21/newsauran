<?php

namespace App\Http\Controllers;

use App\Actions\Assessment\BuildDashboardData;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Throwable;

class DashboardController extends Controller
{
    public function __invoke(Request $request, BuildDashboardData $buildDashboard): View|Response
    {
        $role = (string) $request->session()->get('user_role');
        $principal = (array) $request->session()->get($role, []);

        try {
            $data = $buildDashboard->handle(
                $role,
                $principal,
                $request->query('kwarran'),
                (string) $request->query('cform', 'dashboard'),
                $request->query('cmode'),
            );
        } catch (AuthorizationException $exception) {
            abort(403, $exception->getMessage());
        } catch (Throwable $exception) {
            report($exception);

            return response()->view('errors.sauran-unavailable', status: 503);
        }

        return view('desk', $data);
    }
}
