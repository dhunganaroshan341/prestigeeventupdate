<!-- <?php

namespace App\Http\Controllers;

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

class AdminLeadsController extends Controller
{
    // public function index()
    // {
    //     $leads = Leads::with(['children.spouse'])
    //         ->latest()
    //         ->paginate(5);

    //     return view('frontend.leads.index', compact('leads'));
    // }

    public function index()
    {
        // $leads = Leads::with(['children.spouse'])
        //     ->latest()
        //     ->paginate(5);

        return view('admin.pages.leads.index');
    }


    public function homePage()
    {

        return view('frontend.home');
    }

    public function list()
    {
        $leads = Leads::with(['children.spouse'])
            ->latest()
            ->paginate(5);

        return view('frontend.leads.list', compact('leads'));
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

    public function store(Request $request)
    {
        // dd($request->all());
        dd('test');
        $lead = Leads::create([
            'name'         => $request->name,
            'phone'        => $request->phone,
            'organization' => $request->organization,
        ]);
        if ($request->has('children')) {
            foreach ($request->children as $childData) {
                $child = Children::create([
                    'lead_id'       => $lead->id,
                    'name'          => $childData['name'],
                    'qualification' => $childData['qualification'] ?? null,
                    'location'      => $childData['location'] ?? null,
                    'married'       => $childData['married'] ?? false,
                ]);
                if (!empty($childData['married']) && !empty($childData['spouse_name'])) {
                    ChildSpouse::create([
                        'child_id'    => $child->id,
                        'spouse_name' => $childData['spouse_name'],
                    ]);
                }
            }
        }
        return redirect()->route('leads.index')
            ->with('success', 'Thank You,Your entry has been successfully submitted.');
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

            // Delete children and spouses
            foreach ($lead->children as $child) {
                $child->spouse()->delete();
            }
            $lead->children()->delete();

            $lead->delete();

            DB::commit();

            return redirect()->route('leads.index')
                ->with('success', 'Lead deleted successfully');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Lead deletion failed: ' . $e->getMessage());
            return redirect()->back()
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
} -->
