<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\LeadsRequest;
use App\Models\Children;
use App\Models\ChildSpouse;
use App\Models\Leads;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\FacadesLog;

class LeadsController extends Controller
{
    public function index()
    {
        $leads = Leads::with(['children.spouse'])
            ->latest()
            ->paginate(5);

        return view('frontend.leads.index', compact('leads'));
    }

    public function homePage()
    {

        return view('frontend.home');
    }

    public function list()
    {
        $leads = Leads::with(['children.spouse'])
            ->latest()
            ->paginate(6);
        // dd($leads);
        return view('admin.pages.leads.index', compact('leads'));
    }


    public function create()
    {
        return view('frontend.leads.create');
    }

    // public function store(LeadsRequest $request)
    // {
    //     try {
    //         DB::beginTransaction();

    //         $lead = Leads::create($request->only(['name', 'phone', 'organization']));

    //         $this->saveChildren($lead, $request->children ?? []);

    //         DB::commit();

    //         return redirect()->route('leads.index')
    //             ->with('success', 'Lead saved successfully');
    //     } catch (Exception $e) {
    //         DB::rollBack();
    //         Log::error('Lead creation failed: ' . $e->getMessage());
    //         return redirect()->back()
    //             ->with('error', 'Failed to save lead.');
    //     }
    // }
    public function store(LeadsRequest $request)
    {
        // dd($request->all());
        // Create Lead
        $lead = Leads::create($request->only([
            'name',
            'phone',
            'organization',
            'email',
            'age',
            'father_name',
            'father_age',
            'mother_name',
            'mother_age',
            'married_status',
            'wife_name',
            'wife_age',
            'wife_qualification'
        ]));

        // Handle children
        foreach ($request->children ?? [] as $childData) {
            $spouseData = null;
            if (!empty($childData['spouse_name'])) {
                $spouseData = [
                    'name' => $childData['spouse_name'],
                    'age' => $childData['spouse_age'] ?? null,
                    'qualification' => $childData['spouse_qualification'] ?? null,
                ];
            }

            // Remove spouse fields from child before saving
            $childDataFiltered = collect($childData)->except(['spouse_name', 'spouse_age', 'spouse_qualification'])->toArray();

            $child = $lead->children()->create($childDataFiltered);

            if ($spouseData) {
                $child->spouse()->create($spouseData);
            }
        }

        return redirect()->route('homePage')
            ->with('success', 'Thank You, your entry has been successfully submitted.');
    }




    public function edit(Leads $lead)
    {
        $lead->load('children.spouse');
        dd($lead);
        return view('frontend.leads.edit', compact('lead'));
    }

    public function update(LeadsRequest $request, Leads $lead)
    {
        try {
            DB::beginTransaction();

            $lead->update($request->only(['name', 'phone', 'organization']));

            // Remove old children and spouses
            foreach ($lead->children as $child) {
                $child->spouse()->delete();
            }
            $lead->children()->delete();

            // Save new children and spouses
            $this->saveChildren($lead, $request->children ?? []);

            DB::commit();

            return redirect()->route('leads.index')
                ->with('success', 'Lead updated successfully');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Lead update failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to update lead.');
        }
    }

    public function destroy(Leads $lead)
    {
        try {
            DB::beginTransaction();

            // Delete children and their spouses
            foreach ($lead->children as $child) {
                if ($child->spouse) {
                    $child->spouse->delete();
                }
            }

            $lead->children()->delete();
            $lead->delete();

            DB::commit();

            // Get the updated list of leads to show in the view
            $leads = Leads::all();

            return view('admin.pages.leads.index', compact('leads'))
                ->with('success', 'Lead deleted successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Lead deletion failed: ' . $e->getMessage());

            // You can still return the view with an error message
            $leads = Leads::all();
            return view('admin.pages.leads.index', compact('leads'))
                ->with('error', 'Failed to delete lead.');
        }
    }

    /**
     * Private helper to save children and spouse
     */
    private function saveChildren(Leads $lead, array $children)
    {
        foreach ($children as $childData) {
            $child = $lead->children()->create([
                'name'          => $childData['name'],
                'qualification' => $childData['qualification'] ?? null,
                'location'      => $childData['location'] ?? null,
                'married'       => $childData['married'] ?? false,
            ]);

            if (!empty($childData['married']) && !empty($childData['spouse_name'])) {
                $child->spouse()->create([
                    'spouse_name' => $childData['spouse_name'],
                ]);
            }
        }
    }
}
