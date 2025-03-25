<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StateController extends Controller
{
    public function index()
    {
        $states = [
            "Abia", "Adamawa", "Akwa Ibom", "Anambra", "Bauchi", "Bayelsa", "Benue", "Borno", "Cross River", "Delta",
            "Ebonyi", "Edo", "Ekiti", "Enugu", "Gombe", "Imo", "Jigawa", "Kaduna", "Kano", "Katsina", "Kebbi", "Kogi",
            "Kwara", "Lagos", "Nasarawa", "Niger", "Ogun", "Ondo", "Osun", "Oyo", "Plateau", "Rivers", "Sokoto", "Taraba",
            "Yobe", "Zamfara", "FCT"
        ];

        return view('nationals', compact('states'));
    }

    public function showRegistrationForm(Request $request, $state)
    {
        return view('state_register', compact('state', 'request'));
    }

    public function showSubNational()
    {
        $northernStates = [
            'Jigawa', 'Kaduna', 'Kano', 'Katsina', 'Kebbi', 'Sokoto', 'Zamfara',
            'Adamawa', 'Bauchi', 'Borno', 'Gombe', 'Taraba', 'Yobe', 'Niger', 'Kogi', 'Benue', 'Kwara', 'Plateau', 'FCT'
        ];

        $southernStates = [
            'Abia', 'Anambra', 'Ebonyi', 'Enugu', 'Imo',
            'Akwa Ibom', 'Bayelsa', 'Cross River', 'Delta', 'Edo', 'Rivers',
            'Ekiti', 'Lagos', 'Ogun', 'Ondo', 'Osun', 'Oyo'
        ];

        return view('sub-nationals', compact('northernStates', 'southernStates'));
    }


    public function showRegions()
    {
        $regions = [
            'North Central', 'North East', 'North West',
            'South East', 'South South', 'South West'
        ];

        return view('region', compact('regions'));
    }


}