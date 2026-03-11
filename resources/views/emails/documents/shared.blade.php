<x-mail::message>
# Bonjour,

@if($isRegistered)
**{{ $sender->nom }}** vient de partager un document avec vous @if($groupeNom) via le groupe **{{ $groupeNom }}** @endif sur la plateforme **{{ config('app.name') }}**.
@else
**{{ $sender->nom }}** vous invite @if($groupeNom) (via le groupe **{{ $groupeNom }}**) @endif à accéder à un document partagé sur la plateforme **{{ config('app.name') }}**.

**Remarque importante :** Vous ne possédez pas encore de compte sur notre plateforme. Veuillez cliquer sur le bouton ci-dessous pour créer votre compte et accéder au document.
@endif

---

**Nom :** {{ $document->nom }}  
**Type :** {{ $document->type }}  

@if($shareMessage)
**Message de {{ $sender->nom }} :**  
> {{ $shareMessage }}
@endif

**Permissions accordées :**
@foreach($permissions as $perm)
- {{ $perm }}
@endforeach

---

@php
    if ($isRegistered) {
        if ($token) {
            // Pour les partages individuels, on passe par l'acceptation
            $url = route('gestion.documents.accept-share', ['token' => $token]);
        } else {
            // Pour les partages de groupe (pas de token), on va direct au document/dossier
            if ($document->estDossier()) {
                $url = route('gestion.documents.folder.contents', ['folderId' => $document->id]);
            } else {
                $url = route('gestion.documents.view', ['id' => $document->id]);
            }
        }
    } else {
        // Pour les invités, on les envoie directement sur la page d'inscription
        $url = route('register', ['token' => $token]);
    }
@endphp

<x-mail::button :url="$url">
@if($isRegistered)
Accéder au document
@else
S'inscrire et voir le document
@endif
</x-mail::button>

@if(!$isRegistered && $token)
*Une fois votre inscription terminée avec cette adresse email ({{ $document->shares()->where('token', $token)->first()->email ?? 'votre email' }}), le partage sera automatiquement ajouté à votre espace.*
@endif

Merci,<br>
L'équipe {{ config('app.name') }}
</x-mail::message>
