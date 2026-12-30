<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Return the categories index view
    function index() {
        return 'All Categories List';
    }

    function create() {
        return 'Add New Category Form';
    }

    function show($slug) {
        return 'Category Details: ' . $slug;
    }

    function store(Request $request) {
        return 'Store Category';
    }

    function edit($slug) {
        return 'Edit Category: ' . $slug;
    }

    function update($slug, Request $request) {
        return 'Update Category: ' . $slug;
    }

    function destroy($slug) {
        return 'Delete Category: ' . $slug;
    }
}
