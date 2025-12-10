        @extends('user-master')
        @section('title','Dashboard')
        @extends('user-navbar')
        @extends('user-footer')
        @section('content')
        @if($message = Session::get('success'))
        <div class="alert alert-info">
             {{$message}}
                </div>
                @endif
           
            <div class="container">
                <div class="row">
                <div class="col-md-6 offset-3 col-md-offset-6">
                <div class="card">
                <div class="card-header">Payment</div>
                <form action="{{route('normalType1')}}" method="" id="payDetail">
                                    @csrf
                <div class="col-12 col-md-6">
                  
                                <div class="form-group">
                                    <label for="totalPayment" id="total_amount"  data-amount="{{ $payment['total_amount']}}">Total Amount : {{$payment['total_amount']}}</label>
                               
                                   

                                    @if ($errors->has('totalPayment'))

                                        <span class="text-danger">{{ $errors->first('totalPayment') }}</span>

                                    @endif
                                </div>
                          
                            <div class="col-12 col-md-6">
                            <div class="form-group">
                                    <label for="minimumPayment" id="min_amount" data-amount="{{ $payment['min_payment']}}" >Minimum Amount :{{$payment['min_payment']}} </label>
                                
                                   

                                    @if ($errors->has('minimumPayment'))

                                        <span class="text-danger">{{ $errors->first('minimumPayment') }}</span>

                                    @endif
                                </div>
                            </div>
                        
                            <input type="hidden" value="{{$data1['id']}}" name="service_id">
                            <input type="hidden" name="file_name" value="{{$file_name1}}">
                                    <input type="hidden" name="doc_name" value="{{$doc_name}}">
                         

                            Please Enter Amount Here : <input type="text" name="custom_pay" id="custom_pay2" class="custom_pay2">
                            <div class="col-12 col-md-6">
                        <div class="col-md-6 offset-md-4">

                        <button type="submit" class="btn btn-primary" style="margin-left:100px" id="submit-btn">

                            Submit

                            </button>
                     </div>
                    </form>
                            </div>
                            </div>
                    </div>
                    </div>
                </div>
        </div>
        @endsection
        @section('razorpay-dashboard')
            <script>
              

                  $("#submit-btn").click(function(e){
            e.preventDefault();
            var total_amount = parseInt($('#total_amount').attr("data-amount"));
          var min_amount = parseInt($("#min_amount").attr("data-amount"));
      
          var custom_pay = parseInt($("#custom_pay2").val());
        //   alert(typeof(total_amount));
    
          if((custom_pay >= min_amount) && (custom_pay <= total_amount)){
            
          $("#payDetail").submit();
                
            }
        
            else{ 
                //  alert(total_amount);
           alert("please pay more then minimum amount or less than total amount") ;
            }
         
  });
            </script>
        @endsection