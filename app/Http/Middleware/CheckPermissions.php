<?php

namespace App\Http\Middleware;

use App\Models\Permission;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermissions
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $routeName = $request->route()->getName();

        if (!$routeName) {
            return $next($request);
        }

        // Routes toujours autorisées (Whitelist)
        $publicRoutes = ['403', 'login', 'logout', 'accueil', 'profile.edit', 'profile.update', 'profile.avatar'];
        if (in_array($routeName, $publicRoutes)) {
            return $next($request);
        }

        $user = $request->user();
        if (!$user) {
            return redirect()->route('login');
        }

        // Récupération des permissions de l'utilisateur
        $userPermissions = $user->getAllPermissionNames();
        
        // Sécurité : s'assurer que c'est un tableau (évite l'erreur toArray sur array)
        if (!is_array($userPermissions)) {
            if (method_exists($userPermissions, 'toArray')) {
                $userPermissions = $userPermissions->toArray();
            } else {
                $userPermissions = (array) $userPermissions;
            }
        }
        
        // Extraction de toutes les routes autorisées basées sur les permissions possédées
        $authorizedRoutes = $this->extractAuthorizedRoutes(Permission::PERMISSIONS_DATA, $userPermissions);

        // Si la route actuelle est dans la liste des routes autorisées pour cet utilisateur
        if (in_array($routeName, $authorizedRoutes)) {
            return $next($request);
        }

        // Sinon, redirection vers la page 403
        return redirect()->route('403');
    }

    /**
     * Extrait récursivement les routes autorisées en fonction des permissions de l'utilisateur.
     */
    private function extractAuthorizedRoutes(array $permissionsData, array $userPermissions): array
    {
        $routes = [];
        foreach ($permissionsData as $item) {
            $key = $item['key'] ?? null;
            
            // Si l'utilisateur possède la clé de cet élément (permission ou groupe), on collecte ses routes
            if ($key && in_array($key, $userPermissions)) {
                if (isset($item['routes']) && is_array($item['routes'])) {
                    foreach ($item['routes'] as $route) {
                        if ($route) {
                            $routes[] = (string) $route;
                        }
                    }
                }
            }

            // Exploration récursive pour les enfants (groupes et sous-groupes)
            if (!empty($item['children']) && is_array($item['children'])) {
                $childRoutes = $this->extractAuthorizedRoutes($item['children'], $userPermissions);
                $routes = array_merge($routes, $childRoutes);
            }
        }
        
        // On retourne des noms de routes uniques et on filtre les valeurs vides
        return array_unique(array_filter($routes));
    }
}
