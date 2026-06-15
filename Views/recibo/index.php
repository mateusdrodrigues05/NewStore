<h2 class="text-left top-space">Recibo</h2>
<div class="row">
    <div class="col-sm-12">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th><h3>Data</h3></th>
                    <th><h3>Valor</h3></th>
                    <th><h3>Metodo Pagamento</h3></th>
                     <th><h3>Numero Fatura</h3></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($recibos as $recibo): ?>
                <tr>
                    <td><?= $recibo->data->format('d-m-y') ?></td>
                    <td><?= htmlspecialchars($recibo->valor) ?></td>
                    <td><?= $recibo->metodopagamento ?></td>
                    <td><?= $recibo->fatura?->numero ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- <div class="col-sm-6">
        <a href="<?= url('/produto/create') ?>" class="btn btn-info" role="button">Criar</a>
    </div> -->
</div>
