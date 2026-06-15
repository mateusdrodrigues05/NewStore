<form method="POST" action="<?= url('/recibo') ?>">
    <input type="hidden" name="fatura_id" value="<?= $fatura_id ?>">

    <div class="mb-2">
        <label for="valor">Valor:</label>
        <input type="number" step=".01" min="0.01" max="99999.99" id="valor" name="valor" value="<?= htmlspecialchars($recibo->valor ?? '') ?>">
    </div>
    <div class="mb-2">
        <label for="metodopagamento">Metodo Pagamento</label>
        <input type="text" id="metodopagamento" name="metodopagamento" value="<?= htmlspecialchars($recibo->metodopagamento ?? '') ?>">
        <p>So e permitido pagar em Efetivo, Cartão de débito/crédito e MBWay</p>
    </div>
    <button type="submit" class="btn btn-primary">Criar</button>
</form>
