<form id="editUserForm" method="POST">
    @csrf
    @method('PUT')
    <input type="hidden" name="user_id" value="{{ $utilisateur->id }}">
    <input type="hidden" name="tab" value="{{ request('tab', 'super-admins') }}">
    <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nom complet <span class="text-danger">*</span></label>
                <input type="text" name="nom_complet" class="form-control" value="{{ $utilisateur->personne->nom_complet ?? $utilisateur->username }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Username <span class="text-danger">*</span></label>
                <input type="text" name="username" class="form-control" value="{{ $utilisateur->username }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" value="{{ $utilisateur->email }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Téléphone <span class="text-danger">*</span></label>
                <input type="text" name="telephone" class="form-control" value="{{ $utilisateur->telephone }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Rôle <span class="text-danger">*</span></label>
                <select name="role_id" class="form-select" required id="editRoleSelect">
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" 
                                data-code="{{ $role->code_role }}"
                                {{ $role->id == $utilisateur->role_id ? 'selected' : '' }}>
                            {{ $role->nom_role }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6" id="editEtablissementField" style="{{ $utilisateur->role->code_role === 'SUPER_ADMIN' ? 'display: none;' : '' }}">
                <label class="form-label">Établissement <span class="text-danger">*</span></label>
                <select name="etablissement_id" class="form-select">
                    <option value="">Sélectionner</option>
                    @foreach($etablissements as $etab)
                        <option value="{{ $etab->id }}" 
                                {{ $utilisateur->personne->etablissement_id == $etab->id ? 'selected' : '' }}>
                            {{ $etab->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="actif" id="editActifCheckbox" {{ $utilisateur->actif ? 'checked' : '' }}>
                    <label class="form-check-label" for="editActifCheckbox">
                        Actif
                    </label>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </div>
</form>

<script>
    $(document).ready(function() {
        $('#editRoleSelect').on('change', function() {
            const selectedOption = $(this).find('option:selected');
            const roleCode = selectedOption.data('code');
            
            if (roleCode === 'SUPER_ADMIN') {
                $('#editEtablissementField').hide();
                $('#editEtablissementField select').prop('required', false);
            } else {
                $('#editEtablissementField').show();
                $('#editEtablissementField select').prop('required', true);
            }
        });
    });
</script>