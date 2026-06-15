<?php

use Illuminate\Database\Eloquent\Model;

require_once __DIR__ . '/Fatura.php';

class Recibo extends Model
{
    protected $table = 'recibo';
    protected $fillable = ['data', 'valor', 'metodopagamento'];
    public $timestamps = false;
    protected $casts = ['data' => 'date'];


     public function fatura()
    {
        return $this->belongsTo(Fatura::class);
    }

    public function updateTotal($value)
    {
        $this->valortotal = ($this->valortotal ?? 0) + $value;
        $this->save();
    }

    public function generateNumber()
    {
        $last = Fatura::orderBy('numero', 'desc')->first();
        $this->numero = $last ? $last->numero + 1 : 1;
    }
}
