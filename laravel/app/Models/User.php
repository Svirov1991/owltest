<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\App;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Builder;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    use HasRoles;

    use UsesLandlordConnection;

    protected $connection = 'landlord';

    public const GENDER_MALE = 'male';

    public const GENDER_FEMALE = 'female';

    public static array $genders = [ self::GENDER_MALE, self::GENDER_FEMALE ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'last_name',
        'patronymic',
        'phones',
        'birth_date',
        'gender',
        'photo',
        'email',
        'password',
        'company_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected static function booted()
    {
        static::addGlobalScope('tenant', function ($query) {

            if (App::runningInConsole() || !App::has('auth')) {
                return;
            }

            $tenantId = Tenant::current()?->id;
            if ($tenantId) {
                $query->whereHas('company', function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId);
                });
            }
        });
    }

    public function scopeVisibleForUser($query, ?User $user = null)
    {
        if(!$user){
            $user = auth()?->user();
        }

        if (!$user) {
            return $query;
        }

        $userId = $user->id;

        $userIds = DivisionUser::query()->whereHas('division', function (Builder $q) use ($userId) {
            $q->where('manager_id', $userId)
            ->orWhereHas('usersRelation', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            });
        })->pluck('user_id');

        return $query->whereIn('id', $userIds);
    }

    public function roles(): BelongsToMany
    {
        $relation = $this->morphToMany(
            //config('permission.models.role'),
            Role::class,
            'model',
            config('permission.table_names.model_has_roles'),
            config('permission.column_names.model_morph_key'),
            app(PermissionRegistrar::class)->pivotRole
        );

        if (! app(PermissionRegistrar::class)->teams) {
            return $relation;
        }

        $teamsKey = app(PermissionRegistrar::class)->teamsKey;
        $relation->withPivot($teamsKey);
        $teamField = config('permission.table_names.roles').'.'.$teamsKey;

        return $relation->wherePivot($teamsKey, getPermissionsTeamId())
            ->where(fn ($q) => $q->whereNull($teamField)->orWhere($teamField, getPermissionsTeamId()));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'phones' => 'array',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function divisions(){
        return $this->belongsToMany(Division::class);
    }
}
