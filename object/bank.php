<?php
class bankaccount{
    private $balance = 0;
    public function deposit($amount){
        $this->balance += $amount;
    }
public function getbalance(){
    return $this->balance;
}
}
$acc = new bankaccount();
$acc->deposit(1000);


?>