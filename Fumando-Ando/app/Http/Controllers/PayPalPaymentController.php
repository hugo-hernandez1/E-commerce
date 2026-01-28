<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PayPal\Rest\ApiContext;
use PayPal\Auth\OAuthTokenCredential;
use PayPal\Api\Amount;
use PayPal\Api\Payer;
use PayPal\Api\Payment;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Transaction;
use PayPal\Api\PaymentExecution;
use Illuminate\Support\Facades\Session;
use App\Models\MachinesModels;

class PayPalPaymentController extends Controller
{
    private $apiContext;

    public function __construct()
    {
        // Configurar las credenciales de PayPal
        $paypalConfig = config('paypal');
        $this->apiContext = new ApiContext(new OAuthTokenCredential(
            $paypalConfig['client_id'],
            $paypalConfig['secret']
        ));
        $this->apiContext->setConfig($paypalConfig['settings']);
    }

    public function payWithPayPal(Request $request)
    {
        $id = Session::get('product_id');
        $type = Session::get('tipo_producto');
        
        // Crear un objeto de pago
        $payment = new Payment();
        $payment->setIntent('sale');


        // Configurar el monto
        $amount = new Amount();
        if($type == 'pedido'){
            $precio = Session::get('totalPrice');
            $amount->setTotal($precio);
        }
        elseif($type == 'maquina'){
            $producto = MachinesModels::findOrFail($id);
            $precio = $producto->rent_price;
            $amount->setTotal($precio);
        }
        $amount->setCurrency('EUR');

        // Configurar el pagador
        $payer = new Payer();
        $payer->setPaymentMethod('paypal');
        $callbackUrl = url('/paypal/status');
        // Configurar la redirección de URLs
        $redirectUrls = new RedirectUrls();
        $redirectUrls->setReturnUrl($callbackUrl)
                     ->setCancelUrl($callbackUrl);

        // Configurar la transacción
        $transaction = new Transaction();
        $transaction->setAmount($amount)
                    ->setDescription('Descripción del pago');

        // Asignar la transacción al pago
        $payment->setPayer($payer)
                ->setRedirectUrls($redirectUrls)
                ->setTransactions([$transaction]);

        // Crear el pago en PayPal y obtener la URL de aprobación
        try {
            
            $payment->create($this->apiContext);
            return redirect()->away($payment->getApprovalLink());
        } catch (\Exception $ex) {
            return back()->withError('Error when processing the payment: ' . $ex->getMessage());
        }
    }

    public function payPalStatus(Request $request)
    {
        // Verificar el estado del pago
        $paymentId = $request->input('paymentId');
        $payerId = $request->input('PayerID');

        if (!$paymentId || !$payerId) {
            return redirect('/')->withError('Error in the transaction.');
        }

        // Obtener el pago desde PayPal
        $payment = Payment::get($paymentId, $this->apiContext);
        $payerInfo = $payment->getPayer()->getPayerInfo();
        $shippingAddress = $payerInfo->getShippingAddress();
        $shippingAddressString = '';

        // Verificar y agregar la línea 1 de la dirección
        if ($shippingAddress->getLine1() !== null) {
            $shippingAddressString .= $shippingAddress->getLine1() . ",";
        }

        // Verificar y agregar la línea 2 de la dirección
        if ($shippingAddress->getLine2() !== null) {
            $shippingAddressString .= $shippingAddress->getLine2() . ",";
        }
        // Verificar y agregar el código postal
        if ($shippingAddress->getPostalCode() !== null) {
            $shippingAddressString .= $shippingAddress->getPostalCode() . ",";
        }

        // Verificar y agregar la ciudad
        if ($shippingAddress->getCity() !== null) {
            $shippingAddressString .= $shippingAddress->getCity() . ",";
        }

        // Verificar y agregar el estado
        if ($shippingAddress->getState() !== null) {
            $shippingAddressString .= $shippingAddress->getState() ;
        }

        $shippingAddressString .= "(";

        // Verificar y agregar el código de país
        if ($shippingAddress->getCountryCode() !== null) {
            $shippingAddressString .= $shippingAddress->getCountryCode();
        }
        $shippingAddressString .= ")";

// Ahora $shippingAddressString es una cadena que representa la dirección de envío completa


       
        // Ejecutar el pago
        $execution = new PaymentExecution();
        $execution->setPayerId($payerId);

        try {
            $result = $payment->execute($execution, $this->apiContext);

            // Procesar el resultado del pago
            if ($result->getState() === 'approved') {
                $id = Session::get('product_id');
                $type = Session::get('tipo_producto');

                if($type == 'maquina'){
                    $ctrl= new CigarreteMachineControler();
                    $idMachine= $ctrl->createMachine($id);
                    $request->session()->put('success', 'Pyment done successfully. Please, add products to your machine');
                    Session::forget('product_id');
                    Session::forget('tipo_producto');
                    return redirect()->route('CigarreteMachine.EditProducts', ['id' => $idMachine]);

                }
                
                

                if ($type == 'pedido') {            
                    $ctrl=new OrdersController();
                    $ctrl->createOrder(Session::get('orderLines'), Session::get('totalPrice'), Session::get('deliveryOption'), Session::get('repetition'), 'user',$shippingAddressString);
                    $request->session()->put('success', 'Payment done successfully. Your order is being processed.');
                    return redirect()->route('orders');
                } else {
            
                    Session::forget('product_id');
                    Session::forget('tipo_producto');
                    return redirect()->route('home')->with('error', 'Error when processing the payment.');
                }
            } else {
                // Pago fallido
                return redirect('/')->withError('The payment was not approved.');
            }
        } catch (\Exception $ex) {
            return redirect('/')->withError('Error when processing the payment: ' . $ex->getMessage());
        }
    }

    public function paymentCancel()
    {
        return redirect('/')->withError('Payment cancelled.');
    }
}


