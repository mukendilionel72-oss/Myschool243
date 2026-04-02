<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Filesystem\Filesystem;

class MakeCustomCrud extends Command
{
    protected $signature = 'make:custom-crud {model}';
    protected $description = 'Génère un CRUD complet avec routes, controller, FormRequest et vues prêtes à l’emploi';

    public function handle()
    {
        $model = Str::studly($this->argument('model'));
        $table = Str::snake(Str::pluralStudly($model));
        $controller = $model.'Controller';

        if (!class_exists("App\\Models\\$model")) {
            $this->error("Le modèle $model n’existe pas.");
            return;
        }

        $fs = new Filesystem();

        // -----------------------------
        // Étape 1 : Colonnes et types
        // -----------------------------
        $columns = Schema::getColumnListing($table);
        $columns = array_diff($columns, ['id','created_at','updated_at']);

        $fields = [];
        foreach ($columns as $col) {
            if (str_ends_with($col,'_id')) $fields[$col] = 'relation';
            elseif (Str::contains($col,['date'])) $fields[$col] = 'date';
            elseif (Str::contains($col,['image','photo','avatar'])) $fields[$col] = 'image';
            elseif (preg_match('/^is_|has_/',$col)) $fields[$col] = 'boolean';
            elseif (in_array($col,['description','content'])) $fields[$col] = 'text';
            else $fields[$col] = 'string';
        }

        // -----------------------------
        // Étape 2 : Créer dossier vues
        // -----------------------------
        $viewPath = resource_path("views/admin/$table");
        if (!is_dir($viewPath)) mkdir($viewPath, 0755, true);

        // -----------------------------
        // Étape 3 : Générer form.blade.php
        // -----------------------------
        $form = "<form method='POST' enctype='multipart/form-data' action=\"{{ isset(\$item) ? route('admin.$table.update', \$item) : route('admin.$table.store') }}\">\n@csrf\n@isset(\$item)\n@method('PUT')\n@endisset\n";

        foreach($fields as $col => $type){
            $label = ucfirst(str_replace('_',' ',$col));
            $form .= "<div class='mb-3'>\n<label class='form-label'>$label</label>\n";

            if($type==='relation'){
                $form .= "<select name='$col' class='form-control'>\n<option value=''>Sélectionnez</option>\n@foreach(\$relations['$col'] ?? [] as \$relItem)\n<option value='{{ \$relItem->id }}' {{ isset(\$item) && \$item->$col==\$relItem->id?'selected':'' }}>{{ \$relItem->name ?? \$relItem->title ?? \$relItem->id }}</option>\n@endforeach\n</select>\n";
            } elseif($type==='text'){
                $form .= "<textarea name='$col' class='form-control' rows='4'>{{ old('$col', \$item->$col ?? '') }}</textarea>\n";
            } elseif($type==='date'){
                $form .= "<input type='date' name='$col' value='{{ old('$col', isset(\$item) && \$item->$col ? \$item->$col->format('Y-m-d') : '') }}' class='form-control'>\n";
            } elseif($type==='boolean'){
                $form .= "<input type='checkbox' name='$col' value='1' {{ old('$col', \$item->$col ?? false)?'checked':'' }}>\n";
            } elseif($type==='image'){
                $form .= "<input type='file' name='$col' class='form-control'>\n@isset(\$item->$col)<img src='{{ asset(\"storage/images/$table/\".\$item->$col) }}' width='100' class='mt-2'>@endisset\n";
            } else {
                $form .= "<input type='text' name='$col' value='{{ old('$col', \$item->$col ?? '') }}' class='form-control'>\n";
            }

            $form .= "</div>\n";
        }

        $form .= "<button class='btn btn-success'>{{ isset(\$item)?'Mettre à jour':'Enregistrer' }}</button>\n</form>";
        $fs->put("$viewPath/form.blade.php",$form);

        // -----------------------------
        // Étape 4 : index.blade.php
        // -----------------------------
        $index = "@extends('layouts.app')\n@section('content')\n<div class='container'>\n<h1 class='mb-4'>Liste des $model</h1>\n";
        $index .= "<a href='{{ route(\"admin.$table.create\") }}' class='btn btn-primary mb-3'>Ajouter</a>\n";
        $index .= "<table class='table table-bordered table-striped'><thead><tr>";
        foreach($fields as $col=>$type) $index .= "<th>$col</th>";
        $index .= "<th>Actions</th></tr></thead><tbody>\n";
        $index .= "@foreach(\$items as \$item)<tr>";
        foreach($fields as $col=>$type){
            if($type==='image') $index .= "<td>@if(\$item->$col)<img src='{{ asset(\"storage/images/$table/\".\$item->$col) }}' width='50'>@endif</td>";
            elseif($type==='boolean') $index .= "<td>{{ \$item->$col?'Oui':'Non' }}</td>";
            else $index .= "<td>{{ \$item->$col }}</td>";
        }
        $index .= "<td>
            <a href='{{ route(\"admin.$table.show\", \$item->id) }}' class='btn btn-info btn-sm'>Voir</a>
            <a href='{{ route(\"admin.$table.edit\", \$item->id) }}' class='btn btn-warning btn-sm'>Modifier</a>
            <form action='{{ route(\"admin.$table.delete\", \$item->id) }}' method='POST' style='display:inline-block'>
            @csrf @method('DELETE')
            <button class='btn btn-danger btn-sm' onclick='return confirm(\"Supprimer ?\")'>Supprimer</button>
            </form>
            </td>";
        $index .= "</tr>@endforeach</tbody></table>\n{{ \$items->links() }}\n</div>\n@endsection";
        $fs->put("$viewPath/index.blade.php",$index);

        // -----------------------------
        // Étape 5 : show.blade.php
        // -----------------------------
        $show = "@extends('layouts.app')\n@section('content')\n<div class='container'><h1>Détails $model</h1><ul class='list-group'>";
        foreach($fields as $col=>$type){
            if($type==='image') $show .= "<li class='list-group-item'><strong>$col:</strong> @if(\$item->$col)<img src='{{ asset(\"storage/images/$table/\".\$item->$col) }}' width='150'>@endif</li>";
            elseif($type==='boolean') $show .= "<li class='list-group-item'><strong>$col:</strong> {{ \$item->$col?'Oui':'Non' }}</li>";
            else $show .= "<li class='list-group-item'><strong>$col:</strong> {{ \$item->$col }}</li>";
        }
        $show .= "</ul></div>\n@endsection";
        $fs->put("$viewPath/show.blade.php",$show);

        // -----------------------------
        // Étape 6 : create & edit incluent form
        // -----------------------------
        $fs->put("$viewPath/create.blade.php","@extends('layouts.app')\n@section('content')\n<div class='container'><h1>Ajouter $model</h1>@include('admin.$table.form')</div>\n@endsection");
        $fs->put("$viewPath/edit.blade.php","@extends('layouts.app')\n@section('content')\n<div class='container'><h1>Modifier $model</h1>@include('admin.$table.form')</div>\n@endsection");

        // -----------------------------
        // Étape 7 : Controller complet
        // -----------------------------
        $controllerPath = app_path("Http/Controllers/$controller.php");
        if(!$fs->exists($controllerPath)){
            $controllerContent = "<?php
namespace App\Http\Controllers;

use App\Models\\$model;
use Illuminate\Http\Request;
use App\Http\Requests\\{$model}Request;
use Illuminate\Support\Facades\Storage;

class $controller extends Controller
{
    public function index(){\$items=$model::paginate(10); return view('admin.$table.index',['items'=>\$items]);}
    public function create(){return view('admin.$table.create');}
    public function store({$model}Request \$request){\$data=\$request->validated();
        if(isset(\$data['image'])){\$data['image']=\$data['image']->store('images/$table','public');}
        $model::create(\$data); return redirect()->route('admin.$table.index')->with('success','$model créé');}
    public function show(\$id){\$item=$model::findOrFail(\$id); return view('admin.$table.show',['item'=>\$item]);}
    public function edit(\$id){\$item=$model::findOrFail(\$id); return view('admin.$table.edit',['item'=>\$item]);}
    public function update({$model}Request \$request, \$id){\$item=$model::findOrFail(\$id); \$data=\$request->validated();
        if(isset(\$data['image'])){if(\$item->image) Storage::disk('public')->delete(\$item->image); \$data['image']=\$data['image']->store('images/$table','public');}
        \$item->update(\$data); return redirect()->route('admin.$table.index')->with('success','$model mis à jour');}
    public function destroy(\$id){\$item=$model::findOrFail(\$id); if(\$item->image) Storage::disk('public')->delete(\$item->image); \$item->delete(); return redirect()->route('admin.$table.index')->with('success','$model supprimé');}
}";
            $fs->put($controllerPath,$controllerContent);
        }

        // -----------------------------
        // Étape 8 : FormRequest dynamique
        // -----------------------------
        $requestPath = app_path("Http/Requests/{$model}Request.php");
        $rules = "";
        foreach($fields as $col=>$type){
            if($type==='string') $rules.="'$col'=>'required|string|max:255',\n";
            elseif($type==='text') $rules.="'$col'=>'nullable|string',\n";
            elseif($type==='date') $rules.="'$col'=>'nullable|date',\n";
            elseif($type==='boolean') $rules.="'$col'=>'nullable|boolean',\n";
            elseif($type==='image') $rules.="'$col'=>'nullable|image|mimes:jpg,jpeg,png,gif',\n";
            elseif($type==='relation') $rules.="'$col'=>'required|exists:'.Str::snake(Str::pluralStudly(str_replace('_id','',$col))).',id',\n";
        }
        $requestContent = "<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class {$model}Request extends FormRequest{
    public function authorize(){return true;}
    public function rules(){return [\n$rules\n];}
}";
        $fs->put($requestPath,$requestContent);

        // -----------------------------
        // Étape 9 : Ajouter routes personnalisées dans web.php
        // -----------------------------
        $webPath = base_path('routes/web.php');
        $routes = "\nRoute::prefix('admin')->namespace('App\Http\Controllers')->name('admin.')->group(function () {\n";
        $routes .= "    Route::get('/$table', '{$controller}@index')->name('{$table}.index');\n";
        $routes .= "    Route::get('/$table/show/{id}', '{$controller}@show')->name('{$table}.show');\n";
        $routes .= "    Route::get('/$table/create', '{$controller}@create')->name('{$table}.create');\n";
        $routes .= "    Route::post('/$table/store', '{$controller}@store')->name('{$table}.store');\n";
        $routes .= "    Route::get('/$table/edit/{id}', '{$controller}@edit')->name('{$table}.edit');\n";
        $routes .= "    Route::put('/$table/update/{id}', '{$controller}@update')->name('{$table}.update');\n";
        $routes .= "    Route::delete('/$table/delete/{id}', '{$controller}@destroy')->name('{$table}.delete');\n";
        $routes .= "});\n";

        $webContent = file_get_contents($webPath);
        if (strpos($webContent, "{$controller}@index") === false) {
            file_put_contents($webPath, $routes, FILE_APPEND);
        }

        $this->info("✅ CRUD complet pour $model généré avec succès !");
    }
}
