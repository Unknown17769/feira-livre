</main>
<footer class="text-center text-secondary small py-3 border-top">
    Sistema de Feira Livre &middot; Desenvolvimento Web I &middot; FATEC Ilha Solteira
</footer>

<!-- Modal de confirmação usado por todas as exclusões -->
<div class="modal fade" id="modalExcluir" tabindex="-1" aria-labelledby="tituloExcluir" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" id="formExcluir">
            <?= campoToken() ?>
            <input type="hidden" name="id" id="idExcluir">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="tituloExcluir">Confirmar exclusão</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body" id="textoExcluir"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-danger">Excluir</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
