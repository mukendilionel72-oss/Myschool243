<?php
namespace App\Console\Commands;

use Illuminate\Support\Str;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MakeEntityCommand extends Command
{
    protected $entityName = '';
    protected $migrationFileName = '';
    protected $action = '';
    protected $fields = [];
    protected $signature = 'make:entity {name?} {--auto : Générer l\'entité à partir de la table de base de données} {--all : Générer les entités pour toutes les tables de la base de données}';
    protected $description = 'Générer une entité avec le nom donné ou toutes les entités de la base de données';

    public function handle()
    {
        // Mode --all : Générer toutes les entités à partir de la base de données
        if ($this->option('all')) {
            $this->generateAllEntities();
            return;
        }

        // Vérifier si un nom d'entité est fourni
        if (!$this->argument('name')) {
            $this->error('Veuillez fournir un nom d\'entité ou utiliser l\'option --all');
            return;
        }

        $this->entityName = ucfirst($this->argument('name'));
        $this->migrationFileName = 'create_' . $this->getTableName() . '_table';

        if (!$this->modelExists($this->entityName)) {
            // Le modèle n'existe pas, donc on le crée
            $this->call('make:model', [
                'name' => $this->entityName,
            ]);
            $this->action = "_CREATE";
        } else {
            // Le modèle existe déjà
            $this->info('Modèle : ' . $this->entityName . ' est déjà créé ');
            $this->action = "_UPDATE";
        }

        // Vérifier si l'option --auto est activée
        if ($this->option('auto')) {
            $this->generateFromDatabase();
        } else {
            // Mode interactif classique
            $this->askForFields();
        }

        if ($this->action === "_CREATE") {
            // Make migration file
            $this->generateMigrationFile();
        } else if ($this->action === "_UPDATE") {
            $this->generateMigrationUpdateFile();
        }

        $this->info('Entité créée : ' . $this->entityName);
    }

    protected function generateAllEntities()
    {
        $this->info('Génération des entités pour toutes les tables de la base de données...');
        
        // Récupérer toutes les tables de la base de données
        $tables = $this->getAllTables();
        
        foreach ($tables as $table) {
            // Ignorer les tables système
            if (in_array($table, ['migrations', 'failed_jobs', 'password_resets', 'personal_access_tokens'])) {
                continue;
            }
            
            $this->info("Traitement de la table: $table");
            
            // Générer le nom de l'entité à partir du nom de la table
            $entityName = $this->generateEntityNameFromTable($table);
            
            $this->entityName = $entityName;
            $this->migrationFileName = 'create_' . $table . '_table';
            
            if (!$this->modelExists($this->entityName)) {
                // Le modèle n'existe pas, donc on le crée
                $this->call('make:model', [
                    'name' => $this->entityName,
                ]);
                $this->action = "_CREATE";
            } else {
                // Le modèle existe déjà
                $this->info('Modèle : ' . $this->entityName . ' est déjà créé ');
                $this->action = "_UPDATE";
            }
            
            // Réinitialiser les champs pour chaque table
            $this->fields = [];
            
            // Générer à partir de la base de données
            $this->generateFromDatabase();
            
            if ($this->action === "_CREATE") {
                // Make migration file
                $this->generateMigrationFile();
            } else if ($this->action === "_UPDATE") {
                $this->generateMigrationUpdateFile();
            }
            
            $this->info('Entité créée : ' . $this->entityName);
            
            // Petite pause pour éviter les conflits de verrouillage de fichier
            usleep(100000); // 100ms
        }
        
        $this->info('Toutes les entités ont été générées avec succès !');
    }

    protected function generateEntityNameFromTable($tableName)
    {
        // Conserver la casse originale du nom de table
        // Si la table est en minuscules, convertir en StudlyCase
        // Si la table a une casse mixte, la conserver
        if ($tableName === strtolower($tableName)) {
            return Str::studly(Str::singular($tableName));
        } else {
            // Conserver la casse originale mais singulariser
            return $this->singularizeKeepCase($tableName);
        }
    }

    protected function singularizeKeepCase($name)
    {
        // Singulariser tout en conservant la casse
        $lowerName = strtolower($name);
        
        // Règles de singularisation courantes
        $singularRules = [
            'ies' => 'y',
            'ses' => 's',
            'xes' => 'x',
            'zes' => 'z',
            'ches' => 'ch',
            'shes' => 'sh',
            'uses' => 'us',
            's' => ''
        ];
        
        foreach ($singularRules as $plural => $singular) {
            if (substr($lowerName, -strlen($plural)) === $plural) {
                $base = substr($name, 0, -strlen($plural));
                return $base . $singular;
            }
        }
        
        return $name;
    }

    protected function getAllTables()
    {
        $connection = DB::getDriverName();
        $tables = [];
        
        if ($connection === 'mysql') {
            $results = DB::select('SHOW TABLES');
            foreach ($results as $result) {
                $tables[] = $result->{'Tables_in_' . DB::getDatabaseName()};
            }
        } elseif ($connection === 'pgsql') {
            $results = DB::select("SELECT tablename FROM pg_catalog.pg_tables WHERE schemaname = 'public'");
            foreach ($results as $result) {
                $tables[] = $result->tablename;
            }
        } elseif ($connection === 'sqlite') {
            $results = DB::select("SELECT name FROM sqlite_master WHERE type='table'");
            foreach ($results as $result) {
                $tables[] = $result->name;
            }
        } else {
            $this->error("Pilote de base de données non supporté: $connection");
            return [];
        }
        
        return $tables;
    }

    protected function generateFromDatabase()
    {
        $tableName = $this->getTableName();
        
        // Vérifier si la table existe dans la base de données
        if (!Schema::hasTable($tableName)) {
            $this->error("La table '$tableName' n'existe pas dans la base de données.");
            return;
        }

        // Récupérer les colonnes de la table
        $columns = Schema::getColumns($tableName);
        
        foreach ($columns as $column) {
            // Ignorer les colonnes par défaut de Laravel
            if (in_array($column['name'], ['id', 'created_at', 'updated_at', 'deleted_at'])) {
                continue;
            }

            // Déterminer le type Laravel à partir du type de colonne
            $type = $this->mapDatabaseTypeToLaravelType($column['type']);
            
            // Déterminer si le champ est nullable (gestion des différentes structures de données)
            $nullable = $this->isColumnNullable($column);
            
            $this->fields[] = [
                'field' => $column['name'],
                'nullable' => $nullable ? 'yes' : 'no',
                'type' => $type,
                'relationType' => null,
            ];
        }

        // Détecter les relations à partir des clés étrangères
        $this->detectRelationsFromDatabase($tableName);
    }

    protected function isColumnNullable($column)
    {
        // Différentes façons de déterminer si une colonne est nullable selon le driver de base de données
        if (isset($column['nullable'])) {
            return $column['nullable'];
        }
        
        if (isset($column['notnull'])) {
            return !$column['notnull'];
        }
        
        if (isset($column['null'])) {
            return $column['null'];
        }
        
        // Par défaut, supposer que la colonne n'est pas nullable
        return false;
    }

    protected function mapDatabaseTypeToLaravelType($databaseType)
    {
        $typeMappings = [
            'int' => 'integer',
            'integer' => 'integer',
            'bigint' => 'bigInteger',
            'varchar' => 'string',
            'text' => 'text',
            'longtext' => 'longText',
            'boolean' => 'boolean',
            'decimal' => 'decimal',
            'float' => 'float',
            'double' => 'double',
            'date' => 'date',
            'datetime' => 'dateTime',
            'timestamp' => 'timestamp',
            'json' => 'json',
            'enum' => 'enum',
            'tinyint' => 'tinyInteger',
            'smallint' => 'smallInteger',
            'mediumint' => 'mediumInteger',
            'char' => 'char',
            'binary' => 'binary',
            'blob' => 'binary',
            'longblob' => 'binary',
        ];

        // Simplifier le type pour la correspondance
        $simpleType = strtolower(preg_replace('/\(.*\)/', '', $databaseType));
        
        return $typeMappings[$simpleType] ?? 'string';
    }

    protected function detectRelationsFromDatabase($tableName)
    {
        try {
            // Récupérer les contraintes de clé étrangère
            $connection = DB::getDriverName();
            $foreignKeys = [];
            
            if ($connection === 'mysql') {
                $foreignKeys = DB::select("
                    SELECT 
                        COLUMN_NAME, 
                        REFERENCED_TABLE_NAME,
                        REFERENCED_COLUMN_NAME
                    FROM 
                        INFORMATION_SCHEMA.KEY_COLUMN_USAGE
                    WHERE 
                        TABLE_NAME = ? 
                        AND TABLE_SCHEMA = DATABASE()
                        AND REFERENCED_TABLE_NAME IS NOT NULL
                ", [$tableName]);
            } elseif ($connection === 'pgsql') {
                $foreignKeys = DB::select("
                    SELECT
                        kcu.column_name as COLUMN_NAME,
                        ccu.table_name as REFERENCED_TABLE_NAME,
                        ccu.column_name as REFERENCED_COLUMN_NAME
                    FROM
                        information_schema.table_constraints AS tc
                        JOIN information_schema.key_column_usage AS kcu
                          ON tc.constraint_name = kcu.constraint_name
                        JOIN information_schema.constraint_column_usage AS ccu
                          ON ccu.constraint_name = tc.constraint_name
                    WHERE
                        tc.constraint_type = 'FOREIGN KEY'
                        AND tc.table_name = ?
                ", [$tableName]);
            } else {
                // Pour SQLite ou autres bases de données
                $this->info("Détection automatique des relations non supportée pour la base de données $connection.");
                return;
            }

            foreach ($foreignKeys as $foreignKey) {
                $referencedTable = $foreignKey->REFERENCED_TABLE_NAME;
                
                // Générer le nom du modèle en conservant la casse originale
                $relatedModel = $this->generateEntityNameFromTable($referencedTable);
                
                // Déterminer le type de relation
                $relationType = $this->determineRelationType($foreignKey->COLUMN_NAME, $tableName, $referencedTable);
                
                $this->fields[] = [
                    'field' => $foreignKey->COLUMN_NAME,
                    'nullable' => 'yes', // Les clés étrangères sont souvent nullable
                    'type' => null,
                    'entityRelation' => $relatedModel,
                    'relationType' => $relationType,
                ];
            }
        } catch (\Exception $e) {
            $this->error("Erreur lors de la détection des relations: " . $e->getMessage());
        }
    }

    protected function determineRelationType($columnName, $currentTable, $foreignTable)
    {
        // Si la colonne se termine par '_id', c'est probablement une relation ManyToOne
        if (Str::endsWith($columnName, '_id')) {
            return 'ManyToOne';
        }
        
        // Vérifier si c'est une table de liaison many-to-many
        if ($this->isPivotTable($currentTable)) {
            return 'ManyToMany';
        }
        
        // Autres logiques de détection de relation
        return 'ManyToOne'; // Par défaut
    }

    protected function isPivotTable($tableName)
    {
        // Vérifier si la table semble être une table de liaison many-to-many
        // Les tables de liaison contiennent souvent deux clés étrangères
        $columns = Schema::getColumns($tableName);
        $foreignKeyCount = 0;
        
        foreach ($columns as $column) {
            if (Str::endsWith($column['name'], '_id')) {
                $foreignKeyCount++;
            }
        }
        
        return $foreignKeyCount >= 2;
    }

    protected function askForFields()
    {
        // Ask for fields (mode interactif original)
        while ($field = $this->ask('Entrez le nom du champ (appuyez sur Entrée pour arrêter)')) {
            $data = $this->askForType();

            if (isset($data['type']) && !isset($data['relationType'])) {
                $this->fields[] = [
                    'field' => $field,
                    'nullable' => $data['nullable'],
                    'type' => Str::lower($data['type']),
                    'relationType' => null,
                ];
            } elseif (isset($data['entityRelation']) && isset($data['relationType'])) {
                $this->fields[] = [
                    'field' => $field,
                    'nullable' => $data['nullable'],
                    'type' => null,
                    'entityRelation' => $data['entityRelation'],
                    'relationType' => $data['relationType'],
                ];
            }
        }
    }

    protected function askForType()
    {
        $defaultType = 'string'; // Valeur par défaut

        $types = [
            'bigIncrements' => 'BIGINT auto-incrémenté non signé (clé primaire)',
            'bigInteger' => 'BIGINT équivalent dans la base de données',
            'binary' => 'BLOB équivalent dans la base de données',
            'boolean' => 'BOOLEAN équivalent dans la base de données',
            'char' => 'CHAR équivalent dans la base de données',
            'date' => 'DATE équivalent dans la base de données',
            'dateTime' => 'DATETIME équivalent dans la base de données',
            'decimal' => 'DECIMAL équivalent avec précision et échelle',
            'double' => 'DOUBLE équivalent dans la base de données',
            'enum' => 'ENUM équivalent dans la base de données',
            'float' => 'FLOAT équivalent dans la base de données',
            'geometry' => 'GEOMETRY équivalent dans la base de données',
            'geometryCollection' => 'GEOMETRYCOLLECTION équivalent dans la base de données',
            'increments' => 'INTEGER auto-incrémenté non signé (clé primaire)',
            'integer' => 'INTEGER équivalent dans la base de données',
            'ipAddress' => 'Adresse IP équivalente dans la base de données',
            'json' => 'JSON équivalent dans la base de données',
            'jsonb' => 'JSONB équivalent dans la base de données',
            'lineString' => 'LINESTRING équivalent dans la base de données',
            'longText' => 'LONGTEXT équivalent dans la base de données',
            'macAddress' => 'Adresse MAC équivalente dans la base de données',
            'mediumIncrements' => 'MEDIUMINT auto-incrémenté non signé (clé primaire)',
            'mediumInteger' => 'MEDIUMINT équivalent dans la base de données',
            'mediumText' => 'MEDIUMTEXT équivalent dans la base de données',
            'morphs' => 'Ajoute INTEGER `{$name}_id` et STRING `{$name}_type`',
            'multiLineString' => 'MULTILINESTRING équivalent dans la base de données',
            'multiPoint' => 'MULTIPOINT équivalent dans la base de données',
            'multiPolygon' => 'MULTIPOLYGON équivalent dans la base de données',
            'nullableMorphs' => 'NULLABLEMORPHS équivalent dans la base de données',
            'nullableUuidMorphs' => 'NULLABLEUUIDMORPHS équivalent dans la base de données',
            'nullableTimestamps' => 'Crée les colonnes `created_at` et `updated_at` nullable',
            'point' => 'POINT équivalent dans la base de données',
            'polygon' => 'POLYGON équivalent dans la base de données',
            'rememberToken' => 'Ajoute `remember_token` en tant que VARCHAR(100)',
            'set' => 'SET équivalent dans la base de données',
            'string' => 'VARCHAR équivalent dans la base de données',
            'smallIncrements' => 'SMALLINT auto-incrémenté non signé (clé primaire)',
            'smallInteger' => 'SMALLINT équivalent dans la base de données',
            'softDeletes' => 'Ajoute `deleted_at` pour les suppressions logiques',
            'softDeletesTz' => 'Ajoute `deleted_at` pour les suppressions logiques avec fuseau horaire',
            'text' => 'TEXT équivalent dans la base de données',
            'time' => 'TIME équivalent dans la base de données',
            'timeTz' => 'TIME équivalent dans la base de données avec fuseau horaire',
            'timestamp' => 'TIMESTAMP équivalent dans la base de données',
            'timestampTz' => 'TIMESTAMP équivalent dans la base de données avec fuseau horaire',
            'timestamps' => 'Ajoute les colonnes `created_at` et `updated_at`',
            'timestampsTz' => 'Ajoute les colonnes `created_at` et `updated_at` avec fuseau horaire',
            'tinyIncrements' => 'TINYINT auto-incrémenté non signé (clé primaire)',
            'tinyInteger' => 'TINYINT équivalent dans la base de données',
            'unsignedBigInteger' => 'BIGINT non signé équivalent dans la base de données',
            'unsignedDecimal' => 'DECIMAL non signé équivalent dans la base de données',
            'unsignedInteger' => 'INTEGER non signé équivalent dans la base de données',
            'unsignedMediumInteger' => 'MEDIUMINT non signé équivalent dans la base de données',
            'unsignedSmallInteger' => 'SMALLINT non signé équivalent dans la base de données',
            'unsignedTinyInteger' => 'TINYINT non signé équivalent dans la base de données',
            'uuid' => 'UUID équivalent dans la base de données',
            'year' => 'YEAR équivalent dans la base de données',
            'relation' => 'Relation avec la base de données',
        ];

        $type = $this->ask('Sélectionnez le type de champ [' . $defaultType . '] ou tapez ? pour l\'aide', $defaultType);

        while (!array_key_exists($type, $types) && $type !== '?') {
            $this->error('Type invalide! Types disponibles: ' . implode(', ', array_keys($types)));
            $type = $this->ask('Sélectionnez le type de champ ou tapez ? pour l\'aide', $defaultType);
        }

        if ($type === '?') {
            $this->showAvailableTypes($types);
            $type = $this->ask('Sélectionnez le type de champ', $defaultType);
        }
        if ($type === 'relation') {
            $relationData = $this->askForRelationType();
        }
        $nullable = $this->ask('Ce champ peut-il être nul ? (oui/non)', 'oui');
        $nullable = strtolower($nullable) === 'oui' ? 'yes' : 'no';

        return [
            'type' => $type,
            'entityRelation' => isset($relationData['entityRelation']) ? $relationData['entityRelation'] : null,
            'relationType' => isset($relationData['relationType']) ? $relationData['relationType'] : null,
            'nullable' => $nullable,
        ];

    }

    protected function askForRelationType()
    {
        $relationTypes = ['OneToOne', 'OneToMany', 'ManyToOne', 'ManyToMany'];

        $entityRelation = $this->ask('Sélectionnez l\'entité à relier ');

        $relationType = $this->choice('Sélectionnez le type de relation:', $relationTypes);

        return [
            'entityRelation' => $entityRelation,
            'relationType' => $relationType
        ];
    }

    protected function showAvailableTypes($types)
    {
        $this->info('Types disponibles avec descriptions:');
        foreach ($types as $typeName => $description) {
            $this->line("- $typeName: $description");
        }
    }

    protected function getTableName()
    {
        // Utiliser le nom de l'entité pour générer le nom de la table
        // Si l'entité a été créée à partir d'une table existante, utiliser le nom original
        if (!empty($this->migrationFileName)) {
            $migrationName = $this->migrationFileName;
            if (strpos($migrationName, 'create_') === 0 && strpos($migrationName, '_table') !== false) {
                $tableName = substr($migrationName, 7, -6);
                return $tableName;
            }
        }
        
        // Fallback: utiliser la convention Laravel standard
        $tableName = Str::plural(strtolower($this->entityName));
        return $tableName;
    }

    protected function generateMigrationFile()
    {
        $tableName = $this->getTableName();
        
        $this->call('make:migration', [
            'name' => $this->migrationFileName,
            '--create' => $tableName,
        ]);

        $migrationFiles = $this->findMigrationFiles($this->migrationFileName);

        if (count($migrationFiles) === 0) {
            $this->error('Fichier de migration non trouvé.');
            return;
        }

        if (count($migrationFiles) > 1) {
            for ($i = 0; $i < count($migrationFiles) - 1; $i++) {
                unlink($migrationFiles[$i]);
            }
        }

        $migrationFile = end($migrationFiles);
        $fileContent = file_get_contents($migrationFile);

        if ($fileContent === false) {
            die("Impossible de lire le fichier de migration.");
        }

        $fieldsToAdd = [];
        $fieldsToRelation = [];
        foreach ($this->fields as $field) {

            $columnName = $field['field'];
            if ($field['type']) {
                $columnType = $field['type'];
                if($field['nullable'] === 'yes'){
                    $fieldsToAdd[] = sprintf("\t\$table->%s('%s')->nullable();", $columnType, $columnName);
                }else{
                    $fieldsToAdd[] = sprintf("\t\$table->%s('%s');", $columnType, $columnName);
                }
            }
            if ($field['relationType']) {
                $entityRelation = $field['entityRelation'];
                $relationType = $field['relationType'];
                $fieldsToRelation[] = [
                    'entityRelation' => $entityRelation,
                    'relationType' => $relationType,
                    'field' => $columnName,
                ];
            }
        }

        $newFields = implode("\n\t\t", $fieldsToAdd);

        // Recherche et remplacement du contenu de la méthode up()
        $fileContent = $this->replaceUpMethodContent($fileContent, $newFields, $tableName, $fieldsToRelation);

        // Écrire le contenu modifié dans le fichier avec gestion d'erreur
        $result = $this->safeFilePutContents($migrationFile, $fileContent);
        
        if (!$result) {
            $this->error("Impossible d'écrire dans le fichier de migration: $migrationFile");
            return;
        }

        // ajout de $fillable
        $fillableFields = array_map(function ($field) {
            return "'$field'";
        }, array_column($this->fields, 'field'));

        $this->updateModelFillable($this->entityName, $fillableFields);
    }

    protected function generateMigrationUpdateFile()
    {
        $tableName = $this->getTableName();
        
        $migrationFiles = $this->findMigrationFiles($this->migrationFileName);

        if (count($migrationFiles) === 0) {
            $this->call('make:migration', [
                'name' => $this->migrationFileName,
                '--create' => $tableName,
            ]);
            $migrationFiles = $this->findMigrationFiles($this->migrationFileName);
        }

        if (count($migrationFiles) > 1) {
            for ($i = 0; $i < count($migrationFiles) - 1; $i++) {
                unlink($migrationFiles[$i]);
            }
        }

        $migrationFile = end($migrationFiles);
        $fileContent = file_get_contents($migrationFile);

        if ($fileContent === false) {
            die("Impossible de lire le fichier de migration.");
        }

        $fieldsToAdd = [];
        $fieldsToRelation = [];

        preg_match_all('/\$table->(.*?)\((.*?)\);/', $fileContent, $matches);

        foreach ($matches[1] as $index => $columnType) {
            $columnName = trim($matches[2][$index], "'");
            if ($columnType !== "id" && $columnType !== "timestamps") {
                $fieldsToAdd[] = sprintf("\t\$table->%s('%s')%s;", $columnType, $columnName, isset($matches[3]) && $matches[3][$index] === '->nullable()' ? '->nullable()' : '');
            }
        }

        foreach ($this->fields as $field) {
            $columnName = $field['field'];
            if ($field['type']) {
                $columnType = $field['type'];
                if($field['nullable'] === 'yes'){
                    $fieldsToAdd[] = sprintf("\t\$table->%s('%s')->nullable();", $columnType, $columnName);
                }else{
                    $fieldsToAdd[] = sprintf("\t\$table->%s('%s');", $columnType, $columnName);
                }
            }
            if ($field['relationType']) {
                $entityRelation = $field['entityRelation'];
                $relationType = $field['relationType'];
                $fieldsToRelation[] = [
                    'entityRelation' => $entityRelation,
                    'relationType' => $relationType,
                    'field' => $columnName,
                ];
            }
        }

        $newFields = implode("\n\t\t", $fieldsToAdd);

        // Recherche et remplacement du contenu de la méthode up()
        $fileContent = $this->replaceUpMethodContent($fileContent, $newFields, $tableName, $fieldsToRelation);

        // Écrire le contenu modifié dans le fichier avec gestion d'erreur
        $result = $this->safeFilePutContents($migrationFile, $fileContent);
        
        if (!$result) {
            $this->error("Impossible d'écrire dans le fichier de migration: $migrationFile");
            return;
        }

        // ajout de $fillable
        $fillableFields = array_map(function ($field) {
            return "'$field'";
        }, array_column($this->fields, 'field'));

        $this->updateModelFillable($this->entityName, $fillableFields);
    }

    protected function safeFilePutContents($filename, $data)
    {
        $maxAttempts = 5;
        $attempt = 0;
        
        while ($attempt < $maxAttempts) {
            try {
                $result = file_put_contents($filename, $data, LOCK_EX);
                if ($result !== false) {
                    return true;
                }
            } catch (\Exception $e) {
                // Ignorer l'exception et réessayer
            }
            
            $attempt++;
            usleep(100000); // Attendre 100ms avant de réessayer
        }
        
        return false;
    }

    protected function replaceUpMethodContent($fileContent, $newFields, $tableName, $fieldsToRelation = null)
    {
        // Début de la méthode up()
        $upStart = strpos($fileContent, 'public function up(): void');
        $upStart = strpos($fileContent, '{', $upStart);
        // Fin de la méthode up()
        $upEnd = strpos($fileContent, '}', $upStart);

        // Extraction du contenu de la méthode up()
        $upMethod = substr($fileContent, $upStart + 1, $upEnd - $upStart - 1);

        // Nouveau contenu de la méthode up()
        $newUpMethod = "\n\t\tSchema::create('$tableName', function (Blueprint \$table) {
        \t\$table->id();
        $newFields
        \t\$table->timestamps();
        ";

        // Ajout des relations si nécessaire
        if ($fieldsToRelation && count($fieldsToRelation) > 0) {
            $newUpMethod .= "});\n\n";
            foreach ($fieldsToRelation as $field) {
                $relatedTable = $this->getTableNameFromEntity($field['entityRelation']);
                $newTableName = $relatedTable;

                if ($field['relationType'] === "OneToOne") {
                    // Gestion OneToOne
                    $newUpMethod .= "\t\tSchema::table('$newTableName', function (Blueprint \$table) {
                    \$table->foreignIdFor(\\App\\Models\\{$this->entityName}::class)->constrained()->onDelete('cascade');
                ";
                    $methodContent_1 = "\n\t\treturn \$this->hasOne(\\App\\Models\\{$field['entityRelation']}::class);\n\t";
                    $methodContent_2 = "\n\t\treturn \$this->belongsTo(\\App\\Models\\{$this->entityName}::class);\n\t";
                    $methodName_1 = lcfirst($field['entityRelation']);
                    $methodName_2 = lcfirst($this->entityName);
                    $this->updateModelWithMethod($this->entityName, $methodName_1, $methodContent_1);
                    $this->updateModelWithMethod($field['entityRelation'], $methodName_2, $methodContent_2);
                } elseif ($field['relationType'] === "OneToMany") {
                    // Gestion OneToMany
                    $newUpMethod .= "\t\tSchema::table('$newTableName', function (Blueprint \$table) {
                    \$table->foreignIdFor(\\App\\Models\\{$this->entityName}::class)->constrained()->onDelete('cascade');
                \n";
                    $methodContent_1 = "\n\t\treturn \$this->hasMany(\\App\\Models\\{$field['entityRelation']}::class);\n\t";
                    $methodContent_2 = "\n\t\treturn \$this->belongsTo(\\App\\Models\\{$this->entityName}::class);\n\t";
                    $methodName_1 = Str::camel(Str::plural($field['entityRelation']));
                    $methodName_2 = lcfirst($this->entityName);
                    $this->updateModelWithMethod($this->entityName, $methodName_1, $methodContent_1);
                    $this->updateModelWithMethod($field['entityRelation'], $methodName_2, $methodContent_2);

                } elseif ($field['relationType'] === "ManyToOne") {
                    // Gestion ManyToOne
                    $newUpMethod .= "\t\tSchema::table('$tableName', function (Blueprint \$table) {
                    \$table->foreignIdFor(\\App\\Models\\{$field['entityRelation']}::class)->constrained()->onDelete('cascade');
                ";
                    $methodContent_1 = "\n\t\treturn \$this->belongsTo(\\App\\Models\\{$field['entityRelation']}::class);\n\t";
                    $methodContent_2 = "\n\t\treturn \$this->hasMany(\\App\\Models\\{$this->entityName}::class);\n\t";
                    $methodName_1 = lcfirst($field['entityRelation']);
                    $methodName_2 = Str::camel(Str::plural($this->entityName));
                    $this->updateModelWithMethod($this->entityName, $methodName_1, $methodContent_1);
                    $this->updateModelWithMethod($field['entityRelation'], $methodName_2, $methodContent_2);

                } elseif ($field['relationType'] === "ManyToMany") {
                    // Gestion ManyToMany
                    $tab = collect([
                        $this->getTableNameFromEntity($this->entityName),
                        $relatedTable,
                    ])->sort()->implode('_');
                    $newUpMethod .= "\t\tSchema::create('" . $tab . "', function (Blueprint \$table) {
                    \$table->foreignIdFor(\\App\\Models\\{$this->entityName}::class)->constrained()->onDelete('cascade');
                    \$table->foreignIdFor(\\App\\Models\\{$field['entityRelation']}::class)->constrained()->onDelete('cascade');
                    \$table->primary(['" . Str::singular($this->getTableNameFromEntity($this->entityName)) . "_id','" . Str::singular($relatedTable) . "_id']);
                ";
                    $methodContent_1 = "\n\t\treturn \$this->belongsToMany(\\App\\Models\\{$field['entityRelation']}::class);\n\t";
                    $methodContent_2 = "\n\t\treturn \$this->belongsToMany(\\App\\Models\\{$this->entityName}::class);\n\t";
                    $methodName_1 = Str::camel(Str::plural($field['entityRelation']));
                    $methodName_2 = Str::camel(Str::plural($this->entityName));
                    $this->updateModelWithMethod($this->entityName, $methodName_1, $methodContent_1);
                    $this->updateModelWithMethod($field['entityRelation'], $methodName_2, $methodContent_2);
                }
            }
        }

        $fileContent = substr_replace($fileContent, $newUpMethod, $upStart + 1, $upEnd - $upStart - 1);
        return $fileContent;
    }

    protected function getTableNameFromEntity($entityName)
    {
        // Si nous avons déjà créé une migration pour cette entité, utiliser le nom de table original
        if (!empty($this->migrationFileName)) {
            $migrationName = $this->migrationFileName;
            if (strpos($migrationName, 'create_') === 0 && strpos($migrationName, '_table') !== false) {
                $tableName = substr($migrationName, 7, -6);
                return $tableName;
            }
        }
        
        // Fallback: utiliser la convention Laravel standard
        return Str::plural(Str::snake($entityName));
    }

    protected function modelExists($modelName)
    {
        $modelFile = app_path('Models/' . $modelName . '.php');
        return File::exists($modelFile);
    }

    protected function findMigrationFiles($migrationFileName)
    {
        return glob(database_path('migrations') . '/*_' . $migrationFileName . '.php');
    }

    protected function findModelFile($modelName)
    {
        $modelFilePath = app_path('Models/' . $modelName . '.php');

        if (file_exists($modelFilePath)) {
            return $modelFilePath;
        }

        return null;
    }

    protected function findModelRelativeFile($modelName)
    {
        $rootPath = base_path();
        $modelFilePath = '/app/Models/' . $modelName . '.php';

        if (file_exists($modelFilePath)) {
            return $modelFilePath;
        }

        return null;
    }

    protected function updateModelFillable($modelName, $fillableArray)
    {
        $modelFile = $this->findModelFile($modelName);

        if ($modelFile) {
            // Lire le contenu du fichier du modèle
            $fileContent = file_get_contents($modelFile);

            // Recherche du tableau fillable
            $fillablePosition = strpos($fileContent, 'protected $fillable');

            if ($fillablePosition !== false) {
                // Si le tableau fillable est trouvé, mettre à jour son contenu
                $fillableStart = strpos($fileContent, '[', $fillablePosition);
                $fillableEnd = strpos($fileContent, ']', $fillableStart);

                // Extraire le contenu du tableau fillable et le convertir en tableau
                $existingFillableString = substr($fileContent, $fillableStart + 1, $fillableEnd - $fillableStart - 1);
                $existingFillable = explode(', ', $existingFillableString);

                // Mettre à jour le contenu du tableau fillable avec les nouveaux champs
                $newFillable = array_merge($existingFillable, $fillableArray);
                $newFillableContent = '[' . implode(', ', $newFillable) . ']';

                // Remplacer le contenu du tableau fillable existant par le nouveau contenu
                $fileContent = substr_replace($fileContent, $newFillableContent, $fillableStart, $fillableEnd - $fillableStart + 1);

                // Écrire le contenu modifié dans le fichier avec gestion d'erreur
                $result = $this->safeFilePutContents($modelFile, $fileContent);
                
                if ($result) {
                    $this->info("Champs fillable mis à jour dans le modèle $modelName.");
                } else {
                    $this->error("Impossible de mettre à jour les champs fillable dans le modèle $modelName.");
                }
            } else {
                // Si le tableau fillable n'est pas trouvé, ajouter le tableau fillable au modèle

                // Trouver la position de la dernière accolade fermante dans le fichier
                $lastBracePosition = strrpos($fileContent, '}');

                // Construire le contenu du nouveau tableau fillable
                $newFillableContent = "\n\tprotected \$fillable = [" . implode(', ', $fillableArray) . "];\n}";

                // Insérer le contenu du nouveau tableau fillable avant la dernière accolade fermante
                $fileContent = substr_replace($fileContent, $newFillableContent, $lastBracePosition, 1);

                // Écrire le contenu modifié dans le fichier avec gestion d'erreur
                $result = $this->safeFilePutContents($modelFile, $fileContent);
                
                if ($result) {
                    $this->info("Champs fillable ajoutés au modèle $modelName.");
                } else {
                    $this->error("Impossible d'ajouter les champs fillable au modèle $modelName.");
                }
            }
        } else {
            $this->error("Fichier de modèle non trouvé pour $modelName");
        }
    }

    protected function updateModelWithMethod($modelName, $methodName, $methodContent)
    {
        $modelFile = $this->findModelFile($modelName);

        if ($modelFile) {
            // Lire le contenu du fichier du modèle
            $fileContent = file_get_contents($modelFile);

            // Vérifier si la méthode existe déjà dans le fichier
            $methodPosition = strpos($fileContent, "public function $methodName()");

            if ($methodPosition !== false) {
                // Si la méthode existe déjà, modifier son contenu
                // Récupérer le début et la fin de la méthode
                $methodStart = strpos($fileContent, '{', $methodPosition);
                $methodEnd = strpos($fileContent, '}', $methodStart);

                // Extraire le contenu de la méthode
                $existingMethod = substr($fileContent, $methodStart + 1, $methodEnd - $methodStart - 1);

                // Remplacer le contenu existant par le nouveau contenu de la méthode
                $fileContent = str_replace($existingMethod, $methodContent, $fileContent);

                // Écrire le contenu modifié dans le fichier avec gestion d'erreur
                $result = $this->safeFilePutContents($modelFile, $fileContent);
                
                if (!$result) {
                    $this->error("Impossible de mettre à jour la méthode $methodName() dans le modèle $modelName.");
                }
            } else {
                // Si la méthode n'existe pas, ajouter la méthode au modèle

                // Trouver la position de la dernière accolade fermante dans le fichier
                $lastBracePosition = strrpos($fileContent, '}');

                // Construire le contenu de la nouvelle méthode
                $newMethodContent = "\n\tpublic function $methodName()\n\t{\n\t\t$methodContent\n\t}\n\n";

                // Insérer le contenu de la nouvelle méthode avant la dernière accolade fermante
                $fileContent = substr_replace($fileContent, $newMethodContent, $lastBracePosition, 0);

                // Écrire le contenu modifié dans le fichier avec gestion d'erreur
                $result = $this->safeFilePutContents($modelFile, $fileContent);
                
                if (!$result) {
                    $this->error("Impossible d'ajouter la méthode $methodName() au modèle $modelName.");
                }
            }

            $m = $this->findModelRelativeFile($modelName);

            $this->info("Modèle $m mis à jour.");
        } else {
            $this->error("Fichier de modèle non trouvé pour $modelName");
        }
    }
}