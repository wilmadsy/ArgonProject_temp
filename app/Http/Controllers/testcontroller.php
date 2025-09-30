<?php

namespace App\Http\Controllers;
   
use App\Models\familycard;
use App\Models\familymember;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// class testcontroller extends Controller
// {
//     public function index(Request $request): View
//     {
//         return view('layouts.pages.family.index');
//     }

//     public function serversidetable(Request $request)
//     {
//         if ($request->ajax()) {
//             if (auth()->user()->role == 'admin') {
                
//                 $data = DB::table('familycards as fc')
//                 ->select(
//                 'fc.id', 
//                 'fc.fc_number', 
//                 'fc.address',
//                 'fc.districk',
//                 DB::raw('(SELECT full_name FROM familycard_detail 
//                         WHERE familycard_id = fc.id AND status = "Ayah" 
//                         LIMIT 1) as kepala_kk')
//                 )
//                 ->orderBy('fc.id', 'desc')
//                 ->get();
//             } else {
//                 $userward = auth()->user()->districk; 
//                 $data = DB::table('familycards as fc')
//                 ->select(
//                 'fc.id', 
//                 'fc.fc_number', 
//                 'fc.address',
//                 'fc.districk',
//                 DB::raw('(SELECT full_name FROM familycard_detail 
//                         WHERE familycard_id = fc.id AND status = "Ayah" 
//                         LIMIT 1) as kepala_kk')
//                 )
//                 ->where('fc.districk', $userward)
//                 ->orderBy('fc.id', 'desc')
//                 ->get();
//             };

//             return datatables()->of($data)
//                 ->addIndexColumn()
//                 ->addColumn('action', function ($row) {
//                     $viewBtn = '<a href="'.route('data.show1', $row->id).'" class="action-btn view-btn">
//                         <i class="fas fa-eye"></i>
//                         <span>View</span>
//                     </a>';
                    
//                     $editBtn = '<a href="'.route('data.edit1', $row->id).'" class="action-btn edit-btn">
//                         <i class="fas fa-edit"></i>
//                         <span>Edit</span>
//                     </a>';
                    
//                     $deleteBtn = '<form action="'.route('data.delete1', $row->id).'" method="POST" class="inline">
//                         '.csrf_field().'
//                         '.method_field('DELETE').'
//                         <button type="submit" class="action-btn delete-btn" onclick="return confirm(\'Hapus data ini?\')">
//                             <i class="fas fa-trash"></i>
//                             <span>Delete</span>
//                         </button>
//                     </form>';
                    
//                     return '<div class="action-buttons">'.$viewBtn.$editBtn.$deleteBtn.'</div>';
//                 })
//                 ->rawColumns(['action'])
//                 ->make(true); 
//         }
//     }

//     public function create()
//     {
//         $fcard = DB::table('familycards')->select()->get();
        
//         return view('layouts.pages.family.create', compact('fcard'));
//     }

//     public function store(Request $request)
//     {
//         $data = [
//             'fc_number' => $request->input('fc_number')->required(),
//             'address' => $request->input('address')->required(),
//             'rt_rw' => $request->input('rt_rw')->required(),
//             'ward' => $request->input('ward')->required(),
//             'districk' => $request->input('districk')->required(),
//             'regency' => $request->input('regency')->required(),
//             'region' => $request->input('region')->required(),
//             'created_at' => now(),
//             'updated_at' => now(),
//         ];

//         DB::table('familycards')->insert($data);

//         return redirect('/kk1/home')->with('success', 'KK Baru Berhasil Ditambahkan!');
//     }

//     public function create_m(string $id)
//     {
//         try {
           
//             $fcard = DB::table('familycards')
//                 ->where('id', $id)
//                 ->first();
    
//             $fmember = DB::table('familycard_detail')
//                 ->where('familycard_id', $id)
//                 ->first();
            
//             return view('layouts.pages.family.create2', compact('fcard', 'fmember'));
//         } catch (\Throwable $th) {
//             throw $th;
//         }
//     }

//     public function store_m(Request $request)
//     {
//         $data = [
//             'familycard_id' => $request->input('familycard_id')->required(),
//             'full_name' => $request->input('full_name')->required(),
//             'pin' => $request->input('pin')->required(),  
//             'gender' => $request->input('gender')->required(),
//             'place_of_birth' => $request->input('place_of_birth')->required(),
//             'date_of_birth' => $request->input('date_of_birth')->required(),
//             'education' => $request->input('education')->required(),
//             'employment' => $request->input('employment')->required(),
//             'status' => $request->input('status')->required(),
//             'created_at' => now(),
//             'updated_at' => now()
//         ];

//         DB::table('familycard_detail')->insert($data);


//         return redirect('/kk1/home')->with('success', 'Anggota KK Berhasil Ditambahkan!');
//     }
   
//     public function show(string $id)
//     {
//         try {
//             $fcard = DB::table('familycards')->where('id', $id)->first();
           
//             $fmember = DB::table('familycard_detail')
//                 ->where('familycard_id', '=', $fcard->id,)
//                 ->paginate(10);
           
//             return view('layouts.pages.family.show', compact('fcard', 'fmember',));
//         } catch (\Throwable $th) {
//             throw $th;
//         }
//     }

//     public function pdf($id)
//     {
//         $mpdf = new \Mpdf\Mpdf();
//         $fcard = DB::table('familycards')->where('id', $id)->first();
//         $fmember = DB::table('familycard_detail')
//             ->where('familycard_id', '=', $fcard->id)
//             ->paginate(10);
//         $mpdf->WriteHTML(view('layouts.pages.family.show', compact('fcard', 'fmember')));
//         $mpdf->Output();
//     }

//     public function dowmload_pdf($id)
//     {
//         $mpdf = new \Mpdf\Mpdf();
//         $fcard = DB::table('familycards')->where('id', $id)->first();
//         $fmember = DB::table('familycard_detail')
//             ->where('familycard_id', '=', $fcard->id)
//             ->paginate(10);
//         $mpdf->WriteHTML(view('layouts.pages.family.show', compact('fcard', 'fmember')));
//         $mpdf->Output('download-pdf-KK.pdf', 'D');
//     }

//     public function edit(string $id)
//     {
//         $fcard = DB::table('familycards')
//             ->where('id', $id)
//             ->first();

//         $fmember = DB::table('familycard_detail')
//             ->where('familycard_id', '=', $id)
//             ->paginate(10);
        
//         return view('layouts.pages.family.edit', compact('fcard', 'fmember'));
//     }

//     public function update(Request $request, string $id)
//     {

//         $validatedData = $request->validate([
//             'fc_number' => 'required',
//             'address' => 'required',
//             'rt_rw' => 'required',
//             'ward' => 'required',
//             'districk' => 'required',
//             'regency' => 'required',
//             'region' => 'required',
//         ]);

//         DB::table('familycards')
//             ->where('id', $id)
//             ->update([
//                 'fc_number' => $validatedData['fc_number'],
//                 'address' => $request->input('address'),
//                 'rt_rw' => $request->input('rt_rw'),
//                 'ward' => $request->input('ward'),
//                 'districk' => $request->input('districk'),
//                 'regency' => $request->input('regency'),
//                 'region' => $request->input('region'),
//                 'updated_at' => now()
//             ]);

//         return redirect("/kk1/show/{$id}")->with('success', 'Data KK Berhasil Diubah');
//     }

//     public function edit_m(string $id)
//     {
//         $fmember = DB::table('familycard_detail')->where('id', $id)->first();

//         $fcard = DB::table('familycards')
//             ->where('id', $fmember->familycard_id)
//             ->first();
       
//         return view('layouts.pages.family.edit2', compact('fcard', 'fmember'));
//     }

//     public function update_m(Request $request, string $id)
//     {
//         $validatedData = $request->validate([
//             'familycard_id' => 'required',
//             'full_name' => 'required',
//             'pin' => 'required',
//             'gender' => 'required',
//             'place_of_birth' => 'required',
//             'date_of_birth' => 'required',
//             'education' => 'required',
//             'employment' => 'required',
//             'status' => 'required',
//         ]);

//         DB::table('familycard_detail')
//             ->where('id', $id)
//             ->update([
//                 'familycard_id' => $validatedData['familycard_id'],
//                 'full_name' => $validatedData['full_name'],
//                 'pin' => $validatedData['pin'],
//                 'gender' => $validatedData['gender'],
//                 'place_of_birth' => $validatedData['place_of_birth'],
//                 'date_of_birth' => $validatedData['date_of_birth'],
//                 'education' => $validatedData['education'],
//                 'employment' => $validatedData['employment'],
//                 'status' => $validatedData['status'],
//             ]);


//         return redirect("/kk1/home")->with('success', 'Anggota KK berhasil diubah');
//     }
    
//     public function destroy(string $id)
//     {
//         DB::table('familycards')->where('id', $id)->delete();

//         return redirect('/kk1/home')->with('success', ' berhasil menghapus Data KK');
//     }

//     public function delete(string $id)
//     {
//         DB::table('familycard_detail')
//             ->where('id', $id)
//             ->delete();

//         return redirect("/kk1/home")->with('success', ' berhasil menghapus Anggota KK');
//     }

//     public function exportExcel()
//     {
//         $fcard = DB::table('familycards as fc')
//         ->select(
//         'fc.id', 
//         'fc.fc_number', 
//         'fc.address',
//         DB::raw('(SELECT full_name FROM familycard_detail 
//                 WHERE familycard_id = fc.id AND status = "Ayah" 
//                 LIMIT 1) as kepala_kk')
//         )
//         ->orderBy('fc.id', 'desc')
//         ->paginate(100);

//         $spreadsheet = new Spreadsheet();
//         $sheet = $spreadsheet->getActiveSheet();

//         $sheet->setCellValue('A1', 'No KK');
//         $sheet->setCellValue('B1', 'alamat');
//         $sheet->setCellValue('C1', 'kepala_kk');

//         $sheet->getColumnDimension('A')->setAutoSize(true);
//         $sheet->getColumnDimension('B')->setAutoSize(true);
//         $sheet->getColumnDimension('C')->setAutoSize(true);

//         $row = 2;

//         foreach($fcard as $data) {
//             $sheet->setCellValue('A' . $row, $data->fc_number);
//             $sheet->setCellValue('B' . $row, $data->address);
//             $sheet->setCellValue('C' . $row, $data->kepala_kk);
//             $row++;
//         }

//         $writer = new Xlsx($spreadsheet);
//         $fileName = 'familycards.xlsx';
//         $temp_file = tempnam(sys_get_temp_dir(), $fileName);
//         $writer->save($temp_file);

//         return response()->download($temp_file, $fileName)->deleteFileAfterSend(true);
//     }

//     public function importExcel(Request $request)
//     {
//         $request->validate([
//             'file' => 'required|mimes:xlsx,csv,ods,xls'
//         ]);

//         $file = $request->file('file')->getRealPath();
//         $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file);
//         $data = $spreadsheet->getActiveSheet()->toArray();

//         foreach ($data as $key => $row) {
//             if ($key === 0) {
//                 continue; 
//             }

//             $familycardid = DB::table('familycards')->insertGetId([
//                                 'fc_number' => $row[0],
//                                 'address' => $row[1],
//                                 'created_at' => now(),
//                                 'updated_at' => now(),
//                             ]);

//             DB::table('familycard_detail')->insert([
//                 'familycard_id' => $familycardid,
//                 'full_name' => $row[2],
//                 'status' => 'Ayah',
//                 'created_at' => now(),
//                 'updated_at' => now(),
//             ]);
//         }

//         return redirect('/kk1/home')->with('success', 'Data KK berhasil diimpor dari Excel!');
//     }
// }


                // DEBUG: Cek struktur $col
                // dd([
                //     'baris_ke' => $row + 1,
                //     'row_data' => $col,
                //     'index_2_value' => $col[2],
                //     'index_2_type' => gettype($col[2]),
                //     'is_empty' => empty($col[2]),
                //     'is_null' => is_null($col[2]),
                //     'length' => strlen($col[2] ?? '')
                // ]);


                // $fcnum = DB::table('familycards')
                //     ->where('fc_number', $col[0])
                //     ->first();

                // if ($fcnum) {
                //     DB::rollBack();

                //     return redirect()->back()->with('error', "Gagal import! Nomor KK {$col[0]} sudah ada di database.");
                // }
