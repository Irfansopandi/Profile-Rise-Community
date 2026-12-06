<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Services\ProgramPaymentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function __construct(
        private readonly ProgramPaymentService $paymentService
    ) {
    }

    public function index(Request $request): View
    {
        $category = $request->query('category');
        $categories = Program::query()->select('category')->distinct()->pluck('category');

        $programs = Program::query()
            ->when($category, fn ($q) => $q->where('category', $category))
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return view('programs.index', compact('programs', 'categories', 'category'));
    }

    public function show(Request $request, Program $program): View
    {
        $relatedPrograms = Program::where('id', '!=', $program->id)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        $user = $request->user();
        $registrationStatus = $this->paymentService->resolveRegistrationStatus($program, $user);
        $paymentSummary = $this->paymentService->buildPaymentSummary($program);
        $quotaSummary = $program->quotaSummary();
        $benefits = $program->benefitsList();

        return view('programs.show', compact(
            'program',
            'relatedPrograms',
            'registrationStatus',
            'paymentSummary',
            'quotaSummary',
            'benefits'
        ));
    }

    public function checkout(Request $request, Program $program): RedirectResponse
    {
        $result = $this->paymentService->initiateCheckoutPlaceholder($program, $request->user());

        return redirect()
            ->route('programs.show', $program->slug)
            ->with($result['ok'] ? 'payment_info' : 'payment_error', $result['message']);
    }
}
