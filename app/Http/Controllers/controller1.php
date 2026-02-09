<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Controller1 extends Controller
{
	/**
	 * Display a simple welcome page (uses existing welcome view).
	 */
	public function index()
	{
		return view('belajarcontrollers');
	}

	/**
	 * Store a new resource (demo).
	 */
	public function store(Request $request)
	{
		$data = $request->all();
		return response()->json(['message' => 'created', 'data' => $data], 201);
	}

	/**
	 * Display the specified resource.
	 */
	public function show($id)
	{
		return response()->json(['id' => $id]);
	}

	/**
	 * Update the specified resource.
	 */
	public function update(Request $request, $id)
	{
		$data = $request->all();
		return response()->json(['message' => 'updated', 'id' => $id, 'data' => $data]);
	}

	/**
	 * Remove the specified resource.
	 */
	public function destroy($id)
	{
		return response()->json(['message' => 'deleted', 'id' => $id]);
	}
}
