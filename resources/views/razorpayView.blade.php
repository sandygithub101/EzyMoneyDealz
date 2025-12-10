<!-- <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <!-- <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Razorpay Payment</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head> --> 

<!-- <body> -->
    <!-- <div id="app"> -->
        <!-- <main class="py-4"> -->
        @extends('user-master')
        @section('title','Dashboard')
        @extends('user-navbar')
        @extends('user-footer')
        @section('content')
            <div class="container">
                <div class="row">
                    <div class="col-md-6 offset-3 col-md-offset-6">

                        @if($message = Session::get('error'))
                        <div class="alert alert-danger alert-dismissible fade in" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                            <strong>Error!</strong> {{ $message }}
                        </div>
                        @endif

                        @if($message = Session::get('success'))
                        <div class="alert alert-success alert-dismissible fade {{ Session::has('success') ? 'show' : 'in' }}"
                            role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                            <strong>Success!</strong> {{ $message }}
                        </div>
                        @endif

                        <div class="card card-default"> 
                            <div class="card-header">
                                Mg4u.com
                            </div>

                            <div class="card-body text-center">
                                <form action="{{ route('razorpay.payment.store') }}" method="POST">
                                    @csrf
                                    <span>Remain amount to be paid : {{$payment['remain_amount']}}</span><br>
                                    <span>Amount to Pay : {{$payment['custom_pay']}}</span><br>
                                    <input type="hidden" name="service_id" value="{{$data1->id}}">
                                    <input type="hidden" name="file_name" value="{{$file_name1}}">
                                    <input type="hidden" name="doc_name" value="{{$doc_name}}">
                                    <script src="https://checkout.razorpay.com/v1/checkout.js"
                                        data-key="{{ env('RAZORPAY_KEY') }}" 
                                        data-amount="{{$payment['custom_pay']*100}}"
                                        data-buttontext="Pay Now"
                                        data-name="Mg4u.com" 
                                        data-description="Rozerpay"
                                        data-image="https://static.ambitionbox.com/assets/v2/images/rs:fit:1280:960:false:false/bG9jYWw6Ly8vbG9nb3Mvb3JpZ2luYWxzL3R6aS1zb2x1dGlvbnMuanBn.png"
                                        data-prefill.name="mg4u" 
                                        data-prefill.email="mg4u@gmail.com"
                                        data-theme.color="#ff7529">
                                    </script>
                                </form>
                            </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    @endsection
<!-- </body> -->

<!-- </html> -->