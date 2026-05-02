<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\UserRequest;
use App\Rules\Uppercase;

use function Symfony\Component\Clock\now;

class StudentController extends Controller
{
    public function show(){
        $students = DB::table('students')
                   // ->whereBetween('id',[3,6])
                    //  ->orWhere('age','>', 21)
                    ->whereNotBetween('id',[6,7])
                    ->Paginate(4);
                    // ->orWhere('age','<','21')
                    // ->get();
        //  return $students;
        // dd($students);

        return view('allstudents',['data'=> $students]);
        

        // foreach($students as $student){
        //     echo $student->name .  " | "
        //         . $student->email .  " | "
        //         . $student->city .  " | "
        //         . $student->age .  " | " .
        //              "<br/>";
        // }
    }

    public function showsingle(String $id){
        $student = DB::table('students')->where('id',$id)->get();
        //  return $student;
        // dd($students);

         return view('student',['data'=> $student]);
    }
        // this function final backup 
    // public function addstudent(Request $req){
    //     $student = DB::table('students')
    //                 ->insert(  
    //                    [
    //                     'name'=> $req->username,
    //                     'email' =>$req->useremail,
    //                     'age' => $req->userage,
    //                     'city'=> $req->usercity
    //                     // 'created_at'=>now(),
    //                     // 'updated_at'=>now()
    //                     ]
    //                 );
                     
    //                 if($student){
    //                      return redirect()->route('home');
    //                     // echo "<h1>Data Added successfully</h1>";
    //                 }else{
    //                     echo "<h1>Data not Added</h1>";
    //                 }
    // }
public function addstudent(Request $req){
    // $req->validate([
    //     'username'  => 'required|string|max:255',
    //     'useremail' => 'required|email',      // ✅ email format
    //     'userepass' => 'required|alpha_num|min:5',
    //     'userage'   => 'required|integer|between:18,21,', // ✅ integer only
    //     'usercity'  => 'required',
    // ]);

    //  Log::info('Add Student Request Hit');
    // Log::info($req->all());
    // return back();

     $req->validate([
        'username'=>['required',new Uppercase],
        'useremail'=>'required|email',
    ]);
//  return back()->with('success', 'Student added successfully');
    return $req->all();
}

    public function updatepage(String $id){
        // $student =DB::table('students')->where('id',$id)->get();
        $student =DB::table('students')->find($id);
        // return $student;
        return view('updatestudent',['data'=> $student]);

    }

    public function updatestudent(Request $req ,$id){
        // return $req;
        $student = DB::table('students')->where('id',$id)
                                        ->update([
                                                'name'=> $req->username,
                                                'email' =>$req->useremail,
                                                'age' => $req->userage,
                                                'city'=> $req->usercity
                                                 ] );
            if($student){
              return redirect()->route('home');
            // echo "<h1>Data updated successfully</h1>";
            }else{
                 echo "<h1>Data not updated</h1>";
            }
    }

    public function deletestudent(String $id){
        $student = DB::table('students')->where('id',$id)
                                        ->delete();
            if($student){
                return redirect()->route('home');
            }
    }
}
