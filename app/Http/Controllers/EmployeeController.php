<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\EmployeeRequest;
use App\Models\Employee;
use App\Models\Company;

class EmployeeController extends Controller {
    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */

    public function index() {
        $employees = Employee::with( 'company' )
        ->orderBy( 'created_at', 'desc' )
        ->paginate( 10 );

        return view( 'employees.index', compact( 'employees' ) );
    }

    /**
    * Show the form for creating a new resource.
    *
    * @return \Illuminate\Http\Response
    */

    public function create() {
        $mode = 'create';
        $employee = null;
        $companies = Company::all();

        return view( 'employees.form', compact( 'mode', 'employee', 'companies' ) );
    }
    /**
    * Store a newly created resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */

    public function store( EmployeeRequest $request ) {
        $employee = new Employee();
        $employee->first_name = $request->first_name;
        $employee->last_name  = $request->last_name;
        $employee->company_id = $request->company_id;
        $employee->email      = $request->email;
        $employee->phone      = $request->phone;
        $employee->save();

        return redirect()->route( 'employees.index' );
    }

    /**
    * Display the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */

    public function show( Employee $employee ) {
        return view( 'employees.show', compact( 'employee' ) );
    }

    /**
    * Show the form for editing the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */

    public function edit( Employee $employee ) {
        $mode = 'edit';
        $companies = Company::all();

        return view( 'employees.form', compact( 'mode', 'employee', 'companies' ) );
    }

    /**
    * Update the specified resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */

    public function update( EmployeeRequest $request, Employee $employee ) {
        $employee->first_name = $request->first_name;
        $employee->last_name  = $request->last_name;
        $employee->company_id = $request->company_id;
        $employee->email      = $request->email;
        $employee->phone      = $request->phone;
        $employee->save();

        return redirect()->route( 'employees.index' );
    }

    /**
    * Remove the specified resource from storage.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */

    public function destroy( Employee $employee ) {
        $employee->delete();
        return redirect()->route( 'employees.index' );
    }
}