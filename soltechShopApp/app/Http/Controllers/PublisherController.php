<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublisherController extends Controller
{
    // Return the publishers index view
    function index() {
        return 'All Publishers List';
    }

    function create() {
        return 'Add New Publisher Form';
    }

    function show($slug) {
        return 'Publisher Details: ' . $slug;
    }

    function store(Request $request) {
        return 'Store Publisher';
    }

    function edit($slug) {
        return 'Edit Publisher: ' . $slug;
    }

    function update($slug, Request $request) {
        return 'Update Publisher: ' . $slug;
    }

    function destroy($slug) {
        return 'Delete Publisher: ' . $slug;
    }
}
