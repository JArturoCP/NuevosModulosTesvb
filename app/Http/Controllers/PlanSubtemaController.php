<?php

namespace App\Http\Controllers;

use App\Models\PlanSubtema;
use Illuminate\Http\Request;

class PlanSubtemaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $planSubtemas = PlanSubtema::paginate();

        return view('plan-subtemas.index', compact('planSubtemas'))
            ->with('i', (request()->input('page', 1) - 1) * $planSubtemas->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $planSubtema = new PlanSubtema();
        return view('plan-subtema.create', compact('planSubtema'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(PlanSubtema::$rules);

        $planSubtema = PlanSubtema::create($request->all());

        return redirect()->route('plan-subtemas.index')
            ->with('success', 'PlanSubtema created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $planSubtema = PlanSubtema::find($id);

        return view('plan-subtema.show', compact('planSubtema'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_subtema)
    {
        $planSubtema = PlanSubtema::find($id_subtema);

        return redirect("plan-subtemas")
        ->with('edit',$planSubtema);
        return view('plan-subtemas.edit', compact('planSubtema'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  PlanSubtema $planSubtema
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PlanSubtema $planSubtema)
    {
        request()->validate(PlanSubtema::$rules);

        $planSubtema->update($request->all());

        return redirect()->route('plan-subtemas.index')
            ->with('success', 'PlanSubtema updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $planSubtema = PlanSubtema::find($id)->delete();

        return redirect()->route('plan-subtemas.index')
            ->with('success', 'PlanSubtema deleted successfully');
    }
}
