<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\File;
use App\Models\Peticione;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class PeticioneController extends Controller implements HasMiddleware
{
    /**
     * PDF: $this->middleware('auth')->except(['index', 'show']);
     * En Laravel 11/12 ya no se puede poner en el constructor, se hace así:
     */
    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['index', 'show']),
        ];
    }

    /**
     * List action: peticiones aceptadas ordenadas por fecha de creación (paginadas).
     */
    public function index(Request $request)
    {
        try {
            $peticiones = Peticione::where('estado', 'aceptada')
                ->orderBy('created_at', 'desc')
                ->paginate(5);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return view('petitions.index', compact('peticiones'));
    }

    /**
     * List mine action: peticiones creadas por el usuario logueado.
     */
    public function listMine(Request $request)
    {
        try {
            $peticiones = Peticione::where('user_id', Auth::user()->id)
                ->orderBy('created_at', 'desc')
                ->paginate(5);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return view('petitions.index', compact('peticiones'));
    }

    /**
     * View the detail of a peticion.
     */
    public function show(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return view('petitions.show', compact('peticion'));
    }

    /**
     * Sign a Peticion: /peticiones/firmar/{id}
     */
    public function firmar(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
            $user = Auth::user();
            $firmas = $peticion->firmas;
            foreach ($firmas as $firma) {
                if ($firma->id == $user->id) {
                    return back()->withError('Ya has firmado esta petición')->withInput();
                }
            }
            $user_id = [$user->id];
            $peticion->firmas()->attach($user_id);
            $peticion->firmantes = $peticion->firmantes + 1;
            $peticion->save();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->back();
    }

    /**
     * Add a new Peticione: carga el formulario (GET).
     */
    public function create(Request $request)
    {
        try {
            $categorias = Categoria::all();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return view('petitions.edit-add', compact('categorias'));
    }

    /**
     * Add a new Peticione: recibe el formulario (POST).
     */
    public function store(Request $request)
    {
        // En Laravel 12 el Controller base no trae $this->validate(): se usa $request->validate()
        $request->validate([
            'titulo' => 'required|max:255',
            'descripcion' => 'required',
            'destinatario' => 'required',
            'category' => 'required',
            'file' => 'required|image|max:5120', // imagen, máximo 5 MB
        ]);

        $input = $request->all();
        try {
            $category = Categoria::findOrFail($input['category']);
            $user = Auth::user(); // asociarlo al usuario autenticado
            $peticion = new Peticione($input);
            $peticion->categoria()->associate($category);
            $peticion->user()->associate($user);
            $peticion->firmantes = 0;
            $peticion->estado = 'pendiente';
            $res = $peticion->save();
            if ($res) {
                $res_file = $this->fileUpload($request, $peticion->id);
                if ($res_file) {
                    return redirect('/mispeticiones');
                }
                return back()->withError('Error creando la peticion')->withInput();
            }
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return back()->withError('Error creando la peticion')->withInput();
    }

    /**
     * Guarda la imagen en public/peticiones y su nombre en la tabla files.
     */
    public function fileUpload(Request $req, $peticione_id = null)
    {
        $file = $req->file('file');
        $fileModel = new File;
        $fileModel->peticione_id = $peticione_id;
        if ($req->file('file')) {
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move('peticiones', $filename);
            $fileModel->name = $filename;
            $fileModel->file_path = $filename;
            $fileModel->save();

            return $fileModel;
        }

        return null;
    }
}
