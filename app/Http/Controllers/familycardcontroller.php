<?php

namespace App\Http\Controllers;

use App\Models\familycard;
use App\Models\familymember;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpParser\Node\Stmt\TryCatch;


class familycardcontroller extends Controller
{
    public function index(Request $request): View
    {
        try {
            return view('layouts.family.index');
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function serversidetable(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->role == 'admin') {

                    $data = DB::table('familycards as fc')
                        ->select(
                            'fc.id', // Menggunakan ID sebagai primary key
                            'fc.fc_number',
                            'fc.address',
                            'fc.districk',
                            DB::raw('(SELECT full_name FROM familycard_detail 
                        WHERE familycard_id = fc.id AND status = "Ayah" 
                        LIMIT 1) as kepala_kk')
                        )
                        ->orderBy('fc.id', 'desc')
                        ->get();
                } else {
                    $userward = auth()->user()->districk; // Mengambil districk dari user yang sedang  login
                    $data = DB::table('familycards as fc')
                        ->select(
                            'fc.id', // Menggunakan ID sebagai primary key
                            'fc.fc_number',
                            'fc.address',
                            'fc.districk',
                            DB::raw('(SELECT full_name FROM familycard_detail 
                        WHERE familycard_id = fc.id AND status = "Ayah" 
                        LIMIT 1) as kepala_kk')
                        )
                        ->where('fc.districk', $userward)
                        ->orderBy('fc.id', 'desc')
                        ->get();
                };

                return datatables()->of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($row) {
                        $viewBtn = '<a href="' . route('data.show', $row->id) . '" class="action-btn view-btn">
                        <i class="fas fa-eye"></i>
                        <span>View</span>
                    </a>';

                        $editBtn = '<a href="' . route('data.edit', $row->id) . '" class="action-btn edit-btn">
                        <i class="fas fa-edit"></i>
                        <span>Edit</span>
                    </a>';

                        $deleteBtn = '<form action="' . route('data.delete', $row->id) . '" method="POST" class="inline">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit" class="action-btn delete-btn" onclick="return confirm(\'Hapus data ini?\')">
                            <i class="fas fa-trash"></i>
                            <span>Delete</span>
                        </button>
                    </form>';

                        return '<div class="action-buttons">' . $viewBtn . $editBtn . $deleteBtn . '</div>';
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function create()
    {
        try {
            $userkecamatan = auth()->user()->districk; // Mengambil districk dari user yang sedang login
            $fcard = DB::table('familycards')->select()->get();
            // return dd($fcard, $userKecamatan);
            return view('layouts.family.create', compact('fcard', 'userkecamatan'));
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        $data = [
            'fc_number' => $request->input('fc_number'),
            'address' => $request->input('address'),
            'rt_rw' => $request->input('rt_rw'),
            'ward' => $request->input('ward'),
            'districk' => $request->input('districk'),
            'regency' => $request->input('regency'),
            'region' => $request->input('region'),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        try {
            DB::table('familycards')->insert($data);

            DB::commit();
            return redirect('/kk/home')->with('success', 'KK Baru Berhasil Ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack(); // Otomatis batalkan inputan jika terjadi kesalahan
            Log::error('Error tambah KK: ' . $e->getMessage());

            // 4. Pesan error untuk user
            return back()
                ->withInput()
                ->with('error', 'Gagal menambah KK. Error: ' . $e->getMessage()); // Pesan lebih spesifik
        }
    }

    // UNTUK ANGGGOTA KK
    public function create_m(string $id)
    {
        try {
            $fcard = DB::table('familycards')
                ->where('id', $id)
                ->first();
            // $fcard = DB::table('familycards')->select('id', 'fc_number')->get();
            $fmember = DB::table('familycard_detail')
                ->where('familycard_id', $id)
                ->first();
            // return (dd($fcard, $fmember));
            return view('layouts.family.create2', compact('fcard', 'fmember'));
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    // STORE ANGGOTA KELUARGA
    public function store_m(Request $request)
    {
        try {
            $data = [
                'familycard_id' => $request->input('familycard_id'),
                'full_name' => $request->input('full_name'),
                'pin' => $request->input('pin'),
                'gender' => $request->input('gender'),
                'place_of_birth' => $request->input('place_of_birth'),
                'date_of_birth' => $request->input('date_of_birth'),
                'education' => $request->input('education'),
                'employment' => $request->input('employment'),
                'status' => $request->input('status'),
                'created_at' => now(),
                'updated_at' => now()
            ];

            DB::table('familycard_detail')->insert($data);

            return redirect('/kk/home')->with('success', 'Anggota KK Berhasil Ditambahkan!');
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function show(string $id)
    {
        try {
            $fcard = DB::table('familycards')->where('id', $id)->first();
            $fmember = DB::table('familycard_detail')
                ->where('familycard_id', '=', $fcard->id,)
                ->paginate(10);
            // return (dd($fcard,$fmember));
            return view('layouts.family.show', compact('fcard', 'fmember',));
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function pdf($id)
    {
        try {
            $mpdf = new \Mpdf\Mpdf();
            $fcard = DB::table('familycards')->where('id', $id)->first();
            $fmember = DB::table('familycard_detail')
                ->where('familycard_id', '=', $fcard->id)
                ->paginate(10);
            $mpdf->WriteHTML(view('layouts.family.show', compact('fcard', 'fmember')));
            $mpdf->Output();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function dowmload_pdf($id)
    {
        try {
            $mpdf = new \Mpdf\Mpdf();
            $fcard = DB::table('familycards')->where('id', $id)->first();
            $fmember = DB::table('familycard_detail')
                ->where('familycard_id', '=', $fcard->id)
                ->paginate(10);
            $mpdf->WriteHTML(view('layouts.family.show', compact('fcard', 'fmember')));
            $mpdf->Output('download-pdf-KK.pdf', 'D');
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function edit(string $id)
    {
        $fcard = DB::table('familycards')
            ->where('id', $id)
            ->first();

        $fmember = DB::table('familycard_detail')
            ->where('familycard_id', '=', $id)
            ->paginate(10);
        // return dd($fcard,$fmember);
        return view('layouts.family.edit', compact('fcard', 'fmember'));
    }

    public function update(Request $request, string $id)
    {
        try {
            //code...
        } catch (\Throwable $th) {
            //throw $th;
        }
        $validatedData = $request->validate([
            'fc_number' => 'required',
            'address' => 'required',
            'rt_rw' => 'required',
            'ward' => 'required',
            'districk' => 'required',
            'regency' => 'required',
            'region' => 'required',
        ]);

        DB::table('familycards')
            ->where('id', $id)
            ->update([
                'fc_number' => $validatedData['fc_number'],
                'address' => $request->input('address'),
                'rt_rw' => $request->input('rt_rw'),
                'ward' => $request->input('ward'),
                'districk' => $request->input('districk'),
                'regency' => $request->input('regency'),
                'region' => $request->input('region'),
                'updated_at' => now()
            ]);

        // return (dd($validatedData));
        return redirect("/kk/show/{$id}")->with('success', 'Data KK Berhasil Diubah');
    }

    public function edit_m(string $id)
    {
        $fmember = DB::table('familycard_detail')->where('id', $id)->first();

        $fcard = DB::table('familycards')
            ->where('id', $fmember->familycard_id)
            ->first();
        // return dd($fcard);
        return view('layouts.family.edit2', compact('fcard', 'fmember'));
    }

    public function update_m(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'familycard_id' => 'required',
            'full_name' => 'required',
            'pin' => 'required',
            'gender' => 'required',
            'place_of_birth' => 'required',
            'date_of_birth' => 'required',
            'education' => 'required',
            'employment' => 'required',
            'status' => 'required',
        ]);

        DB::table('familycard_detail')
            ->where('id', $id)
            ->update([
                'familycard_id' => $validatedData['familycard_id'],
                'full_name' => $validatedData['full_name'],
                'pin' => $validatedData['pin'],
                'gender' => $validatedData['gender'],
                'place_of_birth' => $validatedData['place_of_birth'],
                'date_of_birth' => $validatedData['date_of_birth'],
                'education' => $validatedData['education'],
                'employment' => $validatedData['employment'],
                'status' => $validatedData['status'],
            ]);


        return redirect("/kk/show/{$id}")->with('success', 'Anggota KK berhasil diubah');
    }

    public function destroy(string $id)
    {
        // dd($id);
        DB::table('familycards')->where('id', $id)->delete();

        return redirect('/kk/home')->with('success', ' berhasil menghapus Data KK');
    }

    public function delete(string $id)
    {
        try {
           DB::table('familycard_detail')
            ->where('id', $id)
            ->delete();

        return redirect("/kk/home")->with('success', ' berhasil menghapus Anggota KK');
        } catch (\Throwable $th) {
            throw $th;
        }
        // dd($id);
        
    }

    public function exportExcel()
    {
         if (auth()->user()->role == 'admin') {

                    $fcard = DB::table('familycards as fc')
                        ->select(
                            'fc.id', // Menggunakan ID sebagai primary key
                            'fc.fc_number',
                            'fc.address',
                            'fc.districk',
                            DB::raw('(SELECT full_name FROM familycard_detail 
                        WHERE familycard_id = fc.id AND status = "Ayah" 
                        LIMIT 1) as kepala_kk')
                        )
                        ->orderBy('fc.id', 'desc')
                        ->get();
                } else {
                    $userward = auth()->user()->districk; // Mengambil districk dari user yang sedang  login
                    $fcard = DB::table('familycards as fc')
                        ->select(
                            'fc.id', // Menggunakan ID sebagai primary key
                            'fc.fc_number',
                            'fc.address',
                            'fc.districk',
                            DB::raw('(SELECT full_name FROM familycard_detail 
                        WHERE familycard_id = fc.id AND status = "Ayah" 
                        LIMIT 1) as kepala_kk')
                        )
                        ->where('fc.districk', $userward)
                        ->orderBy('fc.id', 'desc')
                        ->get();
                };

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set header
        $sheet->setCellValue('A1', 'No KK');
        $sheet->setCellValue('B1', 'alamat');
        $sheet->setCellValue('C1', 'kepala_kk');
        $sheet->setCellValue('D1', 'districk');

        $sheet->getColumnDimension('A')->setAutoSize(true);
        $sheet->getColumnDimension('B')->setAutoSize(true);
        $sheet->getColumnDimension('C')->setAutoSize(true);
        $sheet->getColumnDimension('D')->setAutoSize(true);

        $row = 2;

        foreach ($fcard as $data) {
            $sheet->setCellValue('A' . $row, $data->fc_number);
            $sheet->setCellValue('B' . $row, $data->address);
            $sheet->setCellValue('C' . $row, $data->kepala_kk);
            $sheet->setCellValue('D' . $row, $data->districk);

            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'familycards.xlsx';
        $temp_file = tempnam(sys_get_temp_dir(), $fileName);
        $writer->save($temp_file);

        return response()->download($temp_file, $fileName)->deleteFileAfterSend(true);
    }

    public function importExcel(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|mimes:xlsx,csv,ods,xls'
            ]);

            $file = $request->file('file')->getRealPath();
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file);
            $data = $spreadsheet->getActiveSheet()->toArray();
            $userDistrict = auth()->user()->districk; // District user login

            // dd($data);

            DB::beginTransaction();
            foreach ($data as $row => $col) {
                if ($row === 0) {
                    continue; // Skip header row
                }

                $fc_number = $col[0];
                $address = $col[1];
                $full_name = $col[2];
                $district = $col[3];

                if (empty($fc_number)) {
                    // Jika kolom no kk kosong, lewati baris ini
                    continue;
                }

                // VALIDASI DISTRICT
                if (strtolower(trim($district)) !== strtolower(trim($userDistrict))) {
                    DB::rollBack();
                    return redirect()->back()
                        ->with('error', "Data tidak sesuai dengan district Anda! District Anda: $userDistrict | District di data: $district (Baris " . ($row + 1) . ")");
                }

                $insertId = DB::table('familycards')->insertGetId([
                    'fc_number' => $col[0],
                    'address' => $col[1],
                    'districk' => $col[3],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if (!empty($insertId)) {
                    DB::table('familycard_detail')->insert([
                        'familycard_id' => $insertId,
                        'full_name' => $col[2],
                        'status' => 'Ayah',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            DB::commit();
            return redirect('/kk/home')->with('success', 'Data KK berhasil diimpor dari Excel!');
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}
