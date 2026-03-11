<?php

namespace App\Models;

use App\Domains\ArticleEquipement\Models\ArticleEquipement;
use App\Enums\TypeUser;
use App\Traits\LogsActivity;
use Closure;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Lang;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasPermissions;
use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements MustVerifyEmail, JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable, \Illuminate\Auth\MustVerifyEmail, SoftDeletes;
    use HasRoles, HasPermissions;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = "users";
    public $timestamps = true;
    // protected $rememberTokenName = false;

    //    protected $fillable = [
//        'email',
//        'password',
//        'nom',
//        'pseudo',
//        'login',
////        'role',
//        'type',
//        'statut',
//        'etat_suppression',
//        'date_modification',
//        'param_campagnes_id',
//        'photo',
//    ];

    protected $guarded = ['id'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'privileges' => 'array',
        'email_verified_at' => 'datetime',
        'is_dna' => 'boolean',
    ];



    protected $appends = ['privileges_name', 'image_url'];

    protected function buildMailMessage($url)
    {
        return (new MailMessage)
            ->subject(Lang::get('Verifer votre adresse e-mail'))
            ->line(Lang::get("S'il vous plait clicker sur le boutton"))
            ->action(Lang::get('Verification d\'email'), $url)
            ->line(Lang::get("Si vous n'avez pas creer de compte, Aucune action n'est requise."));
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('ADMIN') || $this->hasRole('SUPER ADMIN');
    }

    public function scopeFiltered($query)
    {
        $search = trim(request('q'));

        if (!empty($search)) {
            $query->where('nom', 'like', "%{$search}%")
                ->orWhere('pseudo', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        }

        return $query;
    }

    public function scopeIsDna($query)
    {
        return $query->where('is_dna', false);
    }

    public function isDNA(): bool
    {
        return $this->is_dna === true;
    }

    public function getIsMeAttribute()
    {
        return $this->id === auth()->user()->id;
    }

    // public function approvisionnements()
    // {
    //     return $this->hasMany(Approvisionnement::class, 'users_id');
    // }

    // public function approvisionnementReglements()
    // {
    //     return $this->hasMany(ApprovisionnementReglement::class, 'users_id');
    // }

    //    public function paramCampagnes()
//    {
//        return $this->hasMany(ParamCampagne::class);
//    }
//
//    public function employesCheckHistory()
//    {
//        return $this->hasMany(EmployeCheckHistorique::class);
//    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function group()
    {
        return $this->belongsTo(UserGroup::class, 'user_group_id');
    }

    public function getPrivilegesNameAttribute()
    {
        if ($this->is_dna) {
            return "DNA";
        }
        return $this->group?->name ?? "";
    }
    public function getPrivilegesAttribute()
    {
        if ($this->is_dna) {
            return $this->getAllPrivilegeKeys();
        }
        return $this->group?->privileges ?? [];
    }

    public function getAcceptedRoutesAttribute()
    {
        if ($this->is_dna) {
            return $this->getAllRoutes();
        }
        return $this->extractAcceptedRoutes(UserGroup::$privileges, $this->privileges);
    }

    private function extractAcceptedRoutes($sources, $privileges)
    {
        $routes = [];
        foreach ($sources as $privilege) {
            if (in_array($privilege['key'], $privileges))
                if (isset($privilege['routes']) && $privilege['routes'])
                    array_push($routes, ...$privilege['routes']);

            if (isset($privilege['children']))
                array_push($routes, ...$this->extractAcceptedRoutes($privilege['children'], $privileges));
        }

        return array_unique($routes);
    }

    public function getImageUrlAttribute()
    {
        if ($this->photo) {
            // Vérifier si la photo est stockée dans le storage public
            if (Storage::disk('public')->exists($this->photo)) {
                return Storage::url($this->photo);
            }
            // Sinon vérifier dans le dossier public directement
            if (file_exists(public_path($this->photo))) {
                return asset($this->photo);
            }
        }

        return asset('profil.png');
    }

    /**
     * Relation: Groupes dont l'utilisateur est membre
     */
    public function groupes(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Groupe::class, 'groupe_user');
    }


     /* Les progressions de l'utilisateur.
     */
    public function progressions()
    {
        return $this->hasMany(\App\Models\GestionModules\Progression::class);
    }


    public function spatieRole()
    {
        return $this->roles()->first();
    }

    /* public function getIsYouAttribute(): bool
    {
        return $this->id == auth()->user()->id;
    } */

    public function getRoleNameAttribute(): string|Closure
    {
        return $this->getRoleNames()->get(0);
    }

    public function getAllPermissionNames(): array
    {
        return $this->getAllPermissions()->pluck('name')->toArray() ?? [];
    }


    /**
     * Récupérer toutes les clés de privilèges disponibles
     */
    private function getAllPrivilegeKeys(): array
    {
        $keys = [];
        $this->extractAllKeys(UserGroup::$privileges, $keys);
        return array_unique($keys);
    }

    /**
     * Extraire récursivement toutes les clés de privilèges
     */
    private function extractAllKeys($privileges, &$keys)
    {
        foreach ($privileges as $privilege) {
            $keys[] = $privilege['key'];

            if (isset($privilege['children'])) {
                $this->extractAllKeys($privilege['children'], $keys);
            }
        }
    }

    /**
     * Récupérer toutes les routes disponibles
     */
    private function getAllRoutes(): array
    {
        $routes = [];
        $this->extractAllRoutes(UserGroup::$privileges, $routes);
        return array_unique($routes);
    }

    /**
     * Extraire récursivement toutes les routes
     */
    private function extractAllRoutes($privileges, &$routes)
    {
        foreach ($privileges as $privilege) {
            if (isset($privilege['routes']) && $privilege['routes']) {
                array_push($routes, ...$privilege['routes']);
            }

            if (isset($privilege['children'])) {
                $this->extractAllRoutes($privilege['children'], $routes);
            }
        }
    }


    public function taches()
    {
        return $this->hasMany(Tache::class, 'user_id');
    }
//    public function taches()
//    {
//        return $this->hasMany(Tache::class, 'user_id');
//    }
//
//    public function spatieRole()
//    {
//        return $this->roles()->first();
//    }
//    public function getRoleNameAttribute(): string|Closure
//    {
//        return $this->getRoleNames()->get(0);
//    }
//
//    public function getAllPermissionNames(): array
//    {
//        return $this->getAllPermissions()->pluck('name')->toArray() ?? [];
//    }
    /**
     * Récupérer toutes les clés de privilèges disponibles
     */
//    private function getAllPrivilegeKeys(): array
//    {
//        $keys = [];
//        $this->extractAllKeys(UserGroup::$privileges, $keys);
//        return array_unique($keys);
//    }

    /**
     * Extraire récursivement toutes les clés de privilèges
     */
//    private function extractAllKeys($privileges, &$keys)
//    {
//        foreach ($privileges as $privilege) {
//            $keys[] = $privilege['key'];
//
//            if (isset($privilege['children'])) {
//                $this->extractAllKeys($privilege['children'], $keys);
//            }
//        }
//    }
    /**
     * Récupérer toutes les routes disponibles
     */
//    private function getAllRoutes(): array
//    {
//        $routes = [];
//        $this->extractAllRoutes(UserGroup::$privileges, $routes);
//        return array_unique($routes);
//    }

    /**
     * Extraire récursivement toutes les routes
     */
//    private function extractAllRoutes($privileges, &$routes)
//    {
//        foreach ($privileges as $privilege) {
//            if (isset($privilege['routes']) && $privilege['routes']) {
//                array_push($routes, ...$privilege['routes']);
//            }
//
//            if (isset($privilege['children'])) {
//                $this->extractAllRoutes($privilege['children'], $routes);
//            }
//        }
//    }

    public function articleequipements()
    {
        return $this->hasMany(ArticleEquipement::class, 'utilisateur_id');
    }

    public function conversations(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Conversation::class, 'conversation_user')
            ->withPivot('last_read_at')
            ->withTimestamps();
    }
}
