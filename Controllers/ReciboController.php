<?php

require_once __DIR__ . '/../Models/Recibo.php';

class ReciboController
{
    public function index(){
        $recibos = Recibo::all();
        $pageTitle = 'Recibos';
        $contentView = __DIR__ . '/../Views/recibo/index.php';
        require __DIR__ . '/../Views/layout.php';
    }

    public function create($fatura_id){
        $pageTitle = 'Criar Recibo';
       
        $contentView = __DIR__ . '/../Views/recibo/create.php';
        require __DIR__ . '/../Views/layout.php';
    }

    public function store()
    {
        $fatura_id = $_POST['fatura_id'] ?? null;
        $valor = $_POST['valor'] ?? null;
        $metodo = $_POST['metodopagamento'] ?? null;

        if (!$fatura_id) {
            die('fatura_id não chegou no POST');
        }

        $fatura = Fatura::find($fatura_id);

        if (!$fatura) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Fatura não existe'];
            header('Location: ' . url('/faturas'));
            exit;
        }

        try {
            $recibo = new recibo();
            $recibo->fatura_id  = $fatura_id;
            $recibo->valor = $valor;
            $recibo->metodopagamento = $metodo;
            $recibo->data = date('d-m-y');
            $recibo->save();

            $totalPago = Recibo::where('fatura_id', $fatura_id)->sum('valor');

            if($totalPago >= $fatura->valortotal){
                $fatura->estado = "Pago";
                $fatura->save();
            }
            

            $_SESSION['flash'] = ['type' => 'success', 'message' => 'recibo adicionada com sucesso'];
            header('Location: ' . url('/fatura/'));
            exit;
        } catch (\Exception $ex) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erro ao adicionar recibo'];
            header('Location: ' . url('/fatura/' . $fatura_id . '/recibo/create'));
            exit;
        }
    }




}
