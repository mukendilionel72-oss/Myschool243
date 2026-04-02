<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PieceJointe extends Model
{
	 use ScopeByEtablissement;

    use HasFactory, SoftDeletes;

    /**
     * La table associée au modèle.
     *
     * @var string
     */
    protected $table = 'pieces_jointes';

    /**
     * Indique si le modèle doit être horodaté.
     * created_at est géré, updated_at n'existe pas dans la table.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'message_id',
        'echange_id',
        'nom_fichier',
        'chemin_fichier',
        'type_fichier',
        'taille',
        'created_at'
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'taille' => 'integer',
        'created_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Les attributs qui doivent être assignés lors de la création.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($piece) {
            if (empty($piece->created_at)) {
                $piece->created_at = now();
            }
        });

        static::deleting(function ($piece) {
            // Supprimer le fichier physique lors de la suppression de l'enregistrement
            if ($piece->chemin_fichier && Storage::disk('public')->exists($piece->chemin_fichier)) {
                Storage::disk('public')->delete($piece->chemin_fichier);
            }
        });
    }

    /**
     * Les types MIME courants avec leurs extensions
     */
    const TYPES_MIME = [
        // Images
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
        'image/svg+xml' => 'svg',
        'image/bmp' => 'bmp',
        
        // Documents
        'application/pdf' => 'pdf',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'application/vnd.ms-excel' => 'xls',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
        'application/vnd.ms-powerpoint' => 'ppt',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
        'text/plain' => 'txt',
        'text/csv' => 'csv',
        'text/html' => 'html',
        'application/rtf' => 'rtf',
        
        // Archives
        'application/zip' => 'zip',
        'application/x-rar-compressed' => 'rar',
        'application/x-7z-compressed' => '7z',
        'application/x-tar' => 'tar',
        'application/gzip' => 'gz',
        
        // Audio/Video
        'audio/mpeg' => 'mp3',
        'audio/wav' => 'wav',
        'audio/ogg' => 'ogg',
        'video/mp4' => 'mp4',
        'video/mpeg' => 'mpeg',
        'video/ogg' => 'ogv',
        'video/webm' => 'webm',
    ];

    /**
     * Les icônes associées aux types de fichiers
     */
    const ICONS = [
        'image' => 'feather-image',
        'pdf' => 'feather-file-text',
        'doc' => 'feather-file',
        'docx' => 'feather-file',
        'xls' => 'feather-file',
        'xlsx' => 'feather-file',
        'ppt' => 'feather-file',
        'pptx' => 'feather-file',
        'txt' => 'feather-file',
        'zip' => 'feather-archive',
        'rar' => 'feather-archive',
        'audio' => 'feather-music',
        'video' => 'feather-video',
        'default' => 'feather-paperclip',
    ];

    /**
     * Les couleurs associées aux types de fichiers
     */
    const COLORS = [
        'image' => 'success',
        'pdf' => 'danger',
        'doc' => 'primary',
        'docx' => 'primary',
        'xls' => 'success',
        'xlsx' => 'success',
        'ppt' => 'warning',
        'pptx' => 'warning',
        'txt' => 'secondary',
        'zip' => 'info',
        'rar' => 'info',
        'audio' => 'purple',
        'video' => 'indigo',
        'default' => 'secondary',
    ];

    // ============================================
    // RELATIONS
    // ============================================

    /**
     * Relation avec le message (si la pièce jointe est liée à un message)
     */
    public function message()
    {
        return $this->belongsTo(MessageDirection::class, 'message_id');
    }

    /**
     * Relation avec l'échange (si la pièce jointe est liée à un échange)
     */
    public function echange()
    {
        return $this->belongsTo(EchangeDirection::class, 'echange_id');
    }

    /**
     * Obtenir l'entité parente (message ou échange)
     */
    public function parent()
    {
        if ($this->message_id) {
            return $this->message();
        }
        return $this->echange();
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour filtrer par message
     */
    public function scopeForMessage($query, $messageId)
    {
        return $query->where('message_id', $messageId);
    }

    /**
     * Scope pour filtrer par échange
     */
    public function scopeForEchange($query, $echangeId)
    {
        return $query->where('echange_id', $echangeId);
    }

    /**
     * Scope pour filtrer par type de fichier
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type_fichier', 'like', $type . '%');
    }

    /**
     * Scope pour les images
     */
    public function scopeImages($query)
    {
        return $query->where('type_fichier', 'like', 'image/%');
    }

    /**
     * Scope pour les PDF
     */
    public function scopePdfs($query)
    {
        return $query->where('type_fichier', 'application/pdf');
    }

    /**
     * Scope pour les documents Word
     */
    public function scopeDocuments($query)
    {
        return $query->where(function($q) {
            $q->where('type_fichier', 'like', 'application/msword%')
              ->orWhere('type_fichier', 'like', 'application/vnd.openxmlformats-officedocument.wordprocessingml%');
        });
    }

    /**
     * Scope pour les feuilles Excel
     */
    public function scopeExcel($query)
    {
        return $query->where(function($q) {
            $q->where('type_fichier', 'like', 'application/vnd.ms-excel%')
              ->orWhere('type_fichier', 'like', 'application/vnd.openxmlformats-officedocument.spreadsheetml%');
        });
    }

    /**
     * Scope pour les présentations
     */
    public function scopePresentations($query)
    {
        return $query->where(function($q) {
            $q->where('type_fichier', 'like', 'application/vnd.ms-powerpoint%')
              ->orWhere('type_fichier', 'like', 'application/vnd.openxmlformats-officedocument.presentationml%');
        });
    }

    /**
     * Scope pour les archives
     */
    public function scopeArchives($query)
    {
        return $query->where(function($q) {
            $q->where('type_fichier', 'like', 'application/zip%')
              ->orWhere('type_fichier', 'like', 'application/x-rar%')
              ->orWhere('type_fichier', 'like', 'application/x-7z%')
              ->orWhere('type_fichier', 'like', 'application/x-tar%')
              ->orWhere('type_fichier', 'like', 'application/gzip%');
        });
    }

    /**
     * Scope pour les fichiers récents
     */
    public function scopeRecents($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // ============================================
    // ATTRIBUTS PERSONNALISÉS
    // ============================================

    /**
     * Obtenir l'extension du fichier
     */
    public function getExtensionAttribute(): string
    {
        return pathinfo($this->nom_fichier, PATHINFO_EXTENSION);
    }

    /**
     * Obtenir la catégorie du fichier
     */
    public function getCategorieAttribute(): string
    {
        if (str_starts_with($this->type_fichier, 'image/')) {
            return 'image';
        }
        
        if ($this->type_fichier === 'application/pdf') {
            return 'pdf';
        }
        
        if (str_contains($this->type_fichier, 'word')) {
            return 'doc';
        }
        
        if (str_contains($this->type_fichier, 'excel') || str_contains($this->type_fichier, 'spreadsheet')) {
            return 'xls';
        }
        
        if (str_contains($this->type_fichier, 'powerpoint') || str_contains($this->type_fichier, 'presentation')) {
            return 'ppt';
        }
        
        if (str_contains($this->type_fichier, 'zip') || str_contains($this->type_fichier, 'rar') || str_contains($this->type_fichier, 'tar') || str_contains($this->type_fichier, '7z')) {
            return 'archive';
        }
        
        if (str_starts_with($this->type_fichier, 'audio/')) {
            return 'audio';
        }
        
        if (str_starts_with($this->type_fichier, 'video/')) {
            return 'video';
        }
        
        return 'other';
    }

    /**
     * Obtenir l'icône du fichier
     */
    public function getIconeAttribute(): string
    {
        return self::ICONS[$this->categorie] ?? self::ICONS['default'];
    }

    /**
     * Obtenir la couleur du fichier
     */
    public function getCouleurAttribute(): string
    {
        return self::COLORS[$this->categorie] ?? self::COLORS['default'];
    }

    /**
     * Obtenir la taille formatée
     */
    public function getTailleFormateeAttribute(): string
    {
        $bytes = $this->taille;
        $units = ['o', 'Ko', 'Mo', 'Go', 'To'];
        
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Obtenir l'URL complète du fichier
     */
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->chemin_fichier);
    }

    /**
     * Vérifier si le fichier est une image
     */
    public function getEstImageAttribute(): bool
    {
        return str_starts_with($this->type_fichier, 'image/');
    }

    /**
     * Vérifier si le fichier est un PDF
     */
    public function getEstPdfAttribute(): bool
    {
        return $this->type_fichier === 'application/pdf';
    }

    /**
     * Vérifier si le fichier est un document
     */
    public function getEstDocumentAttribute(): bool
    {
        return in_array($this->categorie, ['pdf', 'doc', 'xls', 'ppt', 'txt']);
    }

    /**
     * Vérifier si le fichier est une archive
     */
    public function getEstArchiveAttribute(): bool
    {
        return $this->categorie === 'archive';
    }

    /**
     * Vérifier si le fichier est un audio
     */
    public function getEstAudioAttribute(): bool
    {
        return $this->categorie === 'audio';
    }

    /**
     * Vérifier si le fichier est une vidéo
     */
    public function getEstVideoAttribute(): bool
    {
        return $this->categorie === 'video';
    }

    /**
     * Obtenir la date formatée
     */
    public function getDateFormateeAttribute(): string
    {
        return $this->created_at->format('d/m/Y H:i');
    }

    /**
     * Obtenir le temps écoulé
     */
    public function getTempsEcouleAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Obtenir un aperçu du contenu (pour les images)
     */
    public function getApercuAttribute(): ?string
    {
        if ($this->est_image) {
            return $this->url;
        }
        return null;
    }

    // ============================================
    // MÉTHODES
    // ============================================

    /**
     * Uploader un fichier
     */
    public static function upload($file, string $directory = 'pieces-jointes'): array
    {
        $nomFichier = $file->getClientOriginalName();
        $typeFichier = $file->getMimeType();
        $taille = $file->getSize();
        
        // Nettoyer le nom du fichier
        $nomNettoye = preg_replace('/[^a-zA-Z0-9._-]/', '_', $nomFichier);
        $nomUnique = time() . '_' . uniqid() . '_' . $nomNettoye;
        
        $chemin = $file->storeAs($directory, $nomUnique, 'public');
        
        return [
            'nom_fichier' => $nomFichier,
            'chemin_fichier' => $chemin,
            'type_fichier' => $typeFichier,
            'taille' => $taille,
        ];
    }

    /**
     * Créer une pièce jointe pour un message
     */
    public static function createForMessage(int $messageId, $file): self
    {
        $data = self::upload($file, 'messages/' . $messageId);
        
        return self::create(array_merge($data, [
            'message_id' => $messageId,
        ]));
    }

    /**
     * Créer une pièce jointe pour un échange
     */
    public static function createForEchange(int $echangeId, $file): self
    {
        $data = self::upload($file, 'echanges/' . $echangeId);
        
        return self::create(array_merge($data, [
            'echange_id' => $echangeId,
        ]));
    }

    /**
     * Créer plusieurs pièces jointes pour un message
     */
    public static function createMultipleForMessage(int $messageId, array $files): array
    {
        $pieces = [];
        foreach ($files as $file) {
            $pieces[] = self::createForMessage($messageId, $file);
        }
        return $pieces;
    }

    /**
     * Créer plusieurs pièces jointes pour un échange
     */
    public static function createMultipleForEchange(int $echangeId, array $files): array
    {
        $pieces = [];
        foreach ($files as $file) {
            $pieces[] = self::createForEchange($echangeId, $file);
        }
        return $pieces;
    }

    /**
     * Télécharger le fichier
     *
     * @return StreamedResponse
     */
    public function telecharger()
    {
        // Vérifier que le fichier existe
        if (!$this->fichierExiste()) {
            abort(404, 'Le fichier n\'existe pas.');
        }
        
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');
        
        return $disk->download($this->chemin_fichier, $this->nom_fichier);
    }
    /**
     * Supprimer le fichier physique
     */
    public function supprimerFichier(): bool
    {
        if ($this->chemin_fichier && Storage::disk('public')->exists($this->chemin_fichier)) {
            return Storage::disk('public')->delete($this->chemin_fichier);
        }
        return false;
    }

    /**
     * Vérifier si le fichier existe physiquement
     */
    public function fichierExiste(): bool
    {
        return $this->chemin_fichier && Storage::disk('public')->exists($this->chemin_fichier);
    }

    /**
     * Obtenir les informations du fichier
     */
    public function getInfos(): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom_fichier,
            'extension' => $this->extension,
            'categorie' => $this->categorie,
            'type' => $this->type_fichier,
            'taille' => $this->taille,
            'taille_formatee' => $this->taille_formatee,
            'url' => $this->url,
            'icone' => $this->icone,
            'couleur' => $this->couleur,
            'est_image' => $this->est_image,
            'est_pdf' => $this->est_pdf,
            'apercu' => $this->apercu,
            'date' => $this->date_formatee,
            'created_at' => $this->created_at,
        ];
    }

    /**
     * Obtenir le contexte pour l'API
     */
    public function getContexte(): array
    {
        $parent = null;
        if ($this->message_id) {
            $parent = [
                'type' => 'message',
                'id' => $this->message_id,
                'objet' => $this->message?->objet,
            ];
        } elseif ($this->echange_id) {
            $parent = [
                'type' => 'echange',
                'id' => $this->echange_id,
            ];
        }

        return [
            'id' => $this->id,
            'nom' => $this->nom_fichier,
            'extension' => $this->extension,
            'categorie' => $this->categorie,
            'type' => $this->type_fichier,
            'taille' => $this->taille,
            'taille_formatee' => $this->taille_formatee,
            'url' => $this->url,
            'icone' => $this->icone,
            'couleur' => $this->couleur,
            'est_image' => $this->est_image,
            'est_pdf' => $this->est_pdf,
            'est_document' => $this->est_document,
            'est_archive' => $this->est_archive,
            'est_audio' => $this->est_audio,
            'est_video' => $this->est_video,
            'apercu' => $this->apercu,
            'parent' => $parent,
            'fichier_existe' => $this->fichierExiste(),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'date_formatee' => $this->date_formatee,
            'temps_ecoule' => $this->temps_ecoule,
        ];
    }
}