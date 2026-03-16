<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class PrintFunctionController extends Controller
{
    public function print(Employee $employee)
    {
        $employee_deployed_profile = $employee->inventory_assignment_details;

        $employee_deployed_total = $employee->inventory_assignment_details->sum('item_value');

        return view('employees.print', compact('employee', 'employee_deployed_profile', 'employee_deployed_total'));
    }


    public function inventory_overall_print(){

        

        return view('inventory.summary_print');
    }
}
