<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyRequest;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller {
    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */

    public function index() {
        $companies = Company::orderBy( 'created_at', 'desc' )->paginate( 10 );
        return view( 'companies.index', compact( 'companies' ) );
    }

    /**
    * Show the form for creating a new resource.
    *
    * @return \Illuminate\Http\Response
    */

    public function create() {
        $mode = 'create';
        $company = null;
        // no company yet
        return view( 'companies.form', compact( 'mode', 'company' ) );
    }

    /**
    * Store a newly created resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */

    public function store( CompanyRequest $request ) {
        $company = new Company();
        $company->name = $request->name;
        $company->email = $request->email;
        $company->website = $request->website;

        if ( $request->hasFile( 'logo' ) ) {
            $path = $request->file( 'logo' )->store( 'logos', 'public' );
            $company->logo = $path;
            // store the path in DB
        }

        $company->save();

        return redirect()->route( 'companies.index' );
    }

    /**
    * Display the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */

    public function show( $id ) {
        //
    }

    /**
    * Show the form for editing the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */

    public function edit( Company $company ) {
        $mode = 'edit';
        return view( 'companies.form', compact( 'mode', 'company' ) );
    }

    /**
    * Update the specified resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */

    public function update( CompanyRequest $request, Company $company ) {
        $company->name = $request->name;
        $company->email = $request->email;
        $company->website = $request->website;

        if ( $request->hasFile( 'logo' ) ) {
            $path = $request->file( 'logo' )->store( 'logos', 'public' );
            $company->logo = $path;
        }

        $company->save();

        return redirect()->route( 'companies.index' );
    }

    /**
    * Remove the specified resource from storage.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */

    public function destroy( Company $company ) {
        $company->delete();
        return redirect()->route( 'companies.index' );
    }
}