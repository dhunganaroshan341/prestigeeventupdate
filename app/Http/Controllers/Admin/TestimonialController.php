<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\TestimonialRequest;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use DataTables;

class TestimonialController extends BaseController
{
    public function index(Request $request)
    {
        // dd('tsest');
        if ($request->ajax()) {
            $data = Testimonial::latest()->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('status_badge', function ($row) {
                    $color = $row->status === 'Approved' ? 'success' : 'warning';
                    return '<span class="badge bg-' . $color . '">' . $row->status . '</span>';
                })
                ->addColumn('action', function ($item) {
                    return view('components.admin.table.action', [
                        'id' => $item->id,
                        'item' => $item
                    ])->render();
                })



                ->rawColumns(['status_badge', 'action'])
                ->make(true);
        }

        return view('admin.pages.testimonials.index');
    }

    public function store(TestimonialRequest $request)
    {
        // Use enum default if no status sent
        $data = $request->validated();
        $data['status'] = $data['status'] ?? Status::Active->value;

        Testimonial::create($data);

        return $this->successMessage('Testimonial created successfully.');
    }

    public function edit($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        return response()->json($testimonial);
    }

    public function update(TestimonialRequest $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        $data = $request->validated();
        $testimonial->update($data);

        return $this->successMessage('Testimonial updated successfully.');
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->delete();

        return $this->successMessage('Testimonial deleted successfully.');
    }
}
