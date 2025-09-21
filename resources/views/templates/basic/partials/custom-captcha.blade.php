@if(\App\Extension::where('act', 'custom-captcha')->where('status', 1)->first())
    <div class="row recaptcha-input custom-recaptcha">
        <div class="col-md-6 form-group mb-0">
            @php echo  getCustomCaptcha(46,100,'#13c366','','#ffffff',32) @endphp
        </div>
        <div class="col-md-6 form-group mb-0">
            <input type="text" name="captcha" placeholder="Enter Code" class="form-control">
        </div>
    </div>
@endif
