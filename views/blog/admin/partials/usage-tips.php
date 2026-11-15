<?php

declare(strict_types=1);

/**
 * Conseil d’utilisation admin (auth / inscriptions).
 */
?>
<details class="admin-tips">
    <summary>
        <span>Conseils — inscriptions utilisateurs</span>
        <span class="admin-tips__hint">afficher / masquer</span>
    </summary>
    <div class="admin-tips__body">
        <p>
            Le <strong>premier compte</strong> créé devient administrateur.
            Réglez ensuite le mode d’inscription dans <code>.env</code> :
        </p>
        <pre>AUTH_REGISTRATION=direct   # ou confirm</pre>
        <ul>
            <li><code>direct</code> — accès immédiat</li>
            <li><code>confirm</code> — confirmation e-mail (mailer)</li>
        </ul>
    </div>
</details>
