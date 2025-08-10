@extends('admin.dashboard')

@section('content')
    <div class="bg-white p-3 rounded shadow">
        <div class="d-flex justify-content-between mb-3">
            <h4>Student Management</h4>
            <a class="btn btn-success" id="exportBtn">Export to Excel</a>
        </div>

        <div class="card">
            <div class="card-body">
                <table class="table" id="students-table">
                    <thead class="table-primary">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Grade</th>
                            <th>Progress</th>
                            <th>Last Login</th>
                            <th>Status</th>
                            <th class="noExl" style="width:160px;">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
</div>

@endsection

@section('customJs')

    <script type="text/javascript">

        $(function () {
            $('#students-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.students') }}",
                language: {
                    emptyTable: "No jobs available",
                    zeroRecords: "No matching records found",
                    processing: "Loading...",
                    search: "Filter:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ jobs",
                    infoEmpty: "No entries to show",
                    infoFiltered: "(filtered from _MAX_ total jobs)"
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'grade', name: 'grade' },
                    { data: 'progress', name: 'progress', orderable: false, searchable: false },
                    { data: 'last_login', name: 'last_login' },
                    { data: 'status', name: 'status', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });
        });

       $("#exportBtn").click(function() {
            $("#students-table").table2excel({
                exclude: ".noExl",              // skip rows/columns with this class
                name: "Worksheet",
                filename: "students"+{{ time().rand() }},       // file name
                fileext: ".xls"                 // file extension
            });
        });

    </script>

@endsection
