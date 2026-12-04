</main>

    <!-- Burbuja flotante global -->
    <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['employee', 'admin'], true)): ?>
        <button id="btn-reportar-incidente" class="floating-bubble">⚠️ Reportar incidencia</button>

        <!-- Popup Reportar Incidente -->
        <div id="modal-incidente" class="modal-overlay hidden">
            <div class="modal-box">
                <h3>Reportar Conducta de Cliente</h3>
                <form id="form-incidente">
                    
                    <label>Cliente Infractor</label>
                    <select name="id_user" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #d1d5db; border-radius: 6px;">
                        <option value="">-- Selecciona un cliente --</option>
                        <?php
                        require_once __DIR__ . '/api_client.php';
                        if (isset($_SESSION['token'])) {
                            $resU = apiRequest('/users', 'GET', [], $_SESSION['token']);
                            $usuarios = $resU['data']['data'] ?? [];
                            foreach ($usuarios as $u) {
                                if (($u['role_gym'] ?? '') === 'client') {
                                    $nombre = trim(($u['name'] ?? '') . ' ' . ($u['LastnameP'] ?? ''));
                                    echo "<option value='{$u['id_user']}'>#{$u['id_user']} - " . htmlspecialchars($nombre) . "</option>";
                                }
                            }
                        }
                        ?>
                    </select>

                    <label>Motivo / Descripción</label>
                    <textarea name="reason" rows="3" required placeholder="Describe la conducta inapropiada..."></textarea>
                    
                    <label>Sentencia (Sanción)</label>
                    <select name="sentence" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #d1d5db; border-radius: 6px;">
                        <option value="Sanction">Sanción Temporal</option>
                        <option value="Banned">Baneo Total</option>
                    </select>

                    <label>Duración de la sanción</label>
                    <input type="text" name="timeSanctioned" placeholder="Ej. 15 días, 1 mes, Permanente" required>

                    <div class="modal-actions">
                        <button type="button" class="btn-cancel" onclick="cerrarModal('modal-incidente')">Cancelar</button>
                        <button type="submit" class="btn-save" id="btn-guardar-incidente">Guardar Reporte</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <script src="assets/js/app.js"></script>
    
    <!-- Lógica para envío en segundo plano (AJAX) -->
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const formInc = document.getElementById('form-incidente');
        if (formInc) {
            formInc.addEventListener('submit', function(e) {
                e.preventDefault(); // Evita que la página se recargue
                
                const btn = document.getElementById('btn-guardar-incidente');
                const originalText = btn.textContent;
                btn.textContent = 'Enviando...';
                btn.disabled = true;

                const formData = new FormData(this);

                fetch('guardar_incidente.php', {
                    method: 'POST',
                    body: formData
                })
                .then(res => {
                    return res.text().then(text => {
                        try {
                            return JSON.parse(text);
                        } catch (err) {
                            throw new Error("Respuesta no válida del servidor: " + text.substring(0, 100));
                        }
                    });
                })
                .then(data => {
                    if (data.status === 'ok') {
                        alert('✅ Reporte enviado correctamente a los administradores.');
                        formInc.reset();
                        cerrarModal('modal-incidente');
                    } else {
                        // Muestra el error exacto que devolvió la API
                        alert('❌ Error de la API:\n' + data.error);
                    }
                })
                .catch(err => {
                    alert('❌ Error de conexión/red:\n' + err.message);
                })
                .finally(() => {
                    btn.textContent = originalText;
                    btn.disabled = false;
                });
            });
        }
    });
    </script>
</body>
</html>