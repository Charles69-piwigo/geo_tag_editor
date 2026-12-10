<div id="geotag_basemaps_tab">
    <h2>{'Fonds de carte'|@translate}</h2>

    <fieldset>
        <legend>{'Fonds de carte proposés dans l\'éditeur'|@translate}</legend>

        <p class="gte-note">
            {'Cochez les fonds proposés dans l\'éditeur de géolocalisation et dans l\'onglet "Lieux personnels", puis choisissez le fond affiché par défaut. Si plusieurs fonds sont proposés, un sélecteur apparaît en haut à droite de la carte ; le dernier fond choisi par chaque utilisateur est mémorisé dans son navigateur.'|@translate}
        </p>

        <form method="post" action="{$GEOTAG_ADMIN}">
            <input type="hidden" name="pwg_token" value="{$PWG_TOKEN}">

            <table class="table2 gte-basemaps">
                <thead>
                    <tr class="throw">
                        <th>{'Proposé'|@translate}</th>
                        <th>{'Par défaut'|@translate}</th>
                        <th>{'Fond de carte'|@translate}</th>
                        <th>{'Description'|@translate}</th>
                    </tr>
                </thead>
                <tbody>
                {foreach from=$GEOTAG_BASEMAPS item=bm}
                    <tr>
                        <td class="gte-center">
                            <input type="checkbox" name="enabled[]" value="{$bm.ID|escape}" id="gte_bm_{$bm.ID|escape}" {if $bm.ENABLED}checked{/if}>
                        </td>
                        <td class="gte-center">
                            <input type="radio" name="default" value="{$bm.ID|escape}" {if $bm.DEFAULT}checked{/if}>
                        </td>
                        <td><label for="gte_bm_{$bm.ID|escape}"><strong>{$bm.LABEL|escape}</strong></label></td>
                        <td>{$bm.DESC|escape}</td>
                    </tr>
                {/foreach}
                </tbody>
            </table>

            <p class="gte-note">
                {'Les fonds vectoriels nécessitent WebGL dans le navigateur ; à défaut, ils sont remplacés par la carte OpenStreetMap standard.'|@translate}
            </p>

            <p class="formButtons">
                <button type="submit" name="save_basemaps" value="1" class="buttonLike">{'Enregistrer'|@translate}</button>
            </p>
        </form>
    </fieldset>
</div>

<style>
#geotag_basemaps_tab fieldset,
#geotag_basemaps_tab form,
#geotag_basemaps_tab p { text-align: left; }
#geotag_basemaps_tab .gte-note { color: #666; margin: 10px 0 15px 0; max-width: 800px; }
#geotag_basemaps_tab .gte-basemaps { margin: 0; }
#geotag_basemaps_tab .gte-basemaps td,
#geotag_basemaps_tab .gte-basemaps th { padding: 6px 12px; text-align: left; }
#geotag_basemaps_tab .gte-basemaps .gte-center { text-align: center; }
</style>

<script>
// Choisir un fond par défaut coche automatiquement "Proposé"
(function() {
    var radios = document.querySelectorAll('#geotag_basemaps_tab input[name="default"]');
    for (var i = 0; i < radios.length; i++) {
        radios[i].addEventListener('change', function() {
            var cb = document.getElementById('gte_bm_' + this.value);
            if (cb) { cb.checked = true; }
        });
    }
})();
</script>
