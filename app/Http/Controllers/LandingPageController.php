<?php

namespace App\Http\Controllers;

use App\Support\SauranData;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    public function __invoke(): View
    {
        return view('welcome', [
            'metadata' => SauranData::getMetadata(),
            'workflow' => SauranData::getWorkflow(),
            'categories' => SauranData::getCategories(),
            'indicators' => SauranData::getIndicators(),
            'kwarranList' => SauranData::getKwarranList(),
            'zones' => SauranData::getZones(),
            'committee' => SauranData::getCommittee(),
            'faqs' => SauranData::getFaqs(),
            'assessmentYear' => SauranData::getActiveYear(),
        ]);
    }
}
