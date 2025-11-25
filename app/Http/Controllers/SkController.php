<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('sk.index');
    }

    // My Projects Page
    public function myProjects()
    {
        return view('sk.myProjects');
    }

    // Create Projects Page
    public function createProjects()
    {
        return view('sk.createProjects');
    }

    // Reports Page
    public function reports()
    {
        return view('sk.reports');
    }

    // Documents Page
    public function documents()
    {
        return view('sk.documents');
    }

    // Notifications Page
    public function notifications()
    {
        return view('sk.notifications');
    }

    // Profile Page
    public function profile()
    {
        return view('sk.profile');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
