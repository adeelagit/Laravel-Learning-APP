<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = User::roleStudent()->orderBy('id','desc');
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('progress', function($row) {
                    return '<div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-success" style="width: '.$row->progress.'%">
                                '.$row->progress.'%
                            </div>
                        </div>';
                })
                ->editColumn('last_login', function($row) {
                    return $row->last_login ? $row->last_login->format('d M Y') : 'Never';
                })
                ->editColumn('status', function($row) {
                    $class = $row->status ? 'bg-success' : 'bg-danger';
                    return "<span class='badge {$class}'>{$row->statusText}</span>";
                })
                ->addColumn('action', function($row) {
                    $editUrl = route('admin.students.edit', encrypt($row->id));
                    $deleteUrl = route('admin.students.destroy', encrypt($row->id));
                    $class = $row->status ? 'bg-warning':'bg-success';
                    $label = $row->status ? 'Suspend':'Activate';
                    return "
                        <a href='{$editUrl}' class='btn btn-sm btn-warning noExl {$class} text-light'>{$label}</a>
                        <form action='{$deleteUrl}' method='POST' style='display:inline;' onsubmit='return confirm(\"Are you sure?\");'>
                        ".csrf_field().method_field('DELETE')."
                            <button type='submit' class='btn btn-sm btn-danger noExl'>Delete</button>
                        </form>
                        ";
                    })
                ->rawColumns(['progress', 'status', 'action'])
                ->make(true);
            }

        return view('admin.students.index');
    }

    public function edit($encryptedId)
    {
        $id = decrypt($encryptedId); // Decrypt the incoming ID
        $student = User::findOrFail($id); // Fetch the student

        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request,$id)
    {
        $request->validate([
            'status' => 'required|boolean',
        ]);

        $user = User::find(decrypt($id));
        if($user){
            $user->status = $request->status;
            $user->save();
            return redirect()->route('admin.students')->with('success', 'Student Status updated successfully');
        }
    }

    public function destroy($id)
    {
        User::findOrFail(decrypt($id))->delete();
        return redirect()->route('admin.students')->with('success', 'Student deleted successfully');
    }

    
    
}

