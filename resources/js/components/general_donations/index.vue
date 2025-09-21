<style scoped>
.action-link {
    cursor: pointer;
}
</style>
<!-- <style src="vue-tel-input/dist/vue-tel-input.css"></style> -->

<template>
    <div class="container">
        <div class="container">
            <div v-cloak class="justify-content-center row">
                <div class="col-sm-12 text-danger">
                    <p v-if="errors.length">
                        <b>Please correct the following error(s):</b>
                    <ul>
                        <li v-for="error in errors">{{ error }}</li>
                    </ul>
                    </p>
                </div>
            </div>
        </div>

        <section v-if="currentStep == 'cart'">
            <div v-cloak class="container mt-5 mb-5">
                <!--OFSP-Start-->
                <div v-for="program in programs" class="justify-content-between align-items-center mobile-block row service-container">
                    <div class="col-lg-1 col-md-1 col-sm-12 mobile-img-block"><img :src="program.icon" class="img-fluid rounded mobile-img" :alt="program.name"></div>
                    <div class="col-lg-3 col-md-3 col-sm-12"><b>{{ program.name }}</b></div>
                    <div class="col-lg-2 col-md-2 col-sm-12"><b>{{ program.title }}</b></div>
                    <div class="col-lg-2 col-md-2 col-sm-12"><input @change.prevent="updateAmount(program.id)" class="form-control" min="0" type="number" v-model="program.qty" > {{ program.placeholder }}</div>
                    <div class="col-lg-2 col-md-2 col-sm-12"><input @change.prevent="updateAmount(program.id)" v-if="program.enable_monthly" class="form-control" min="1" type="number" v-model="program.months" ><span v-if="program.enable_monthly">{{ program.month_placeholder }}</span></div>
                    <div class="col-lg-2 col-md-2 col-sm-12 disabled">{{ formatNumber(program.amount) }}</div>
                </div>
                <!--OFSP-End-->


                <div class="justify-content-center row">
                    <div class="col-lg-4 col-md-4 col-sm-12">
                        <div class="d-flex flex-row align-items-center mt-3 p-2 bg-white rounded">
                            <b>Total :</b><span>{{ formatNumber(total) }}</span>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12">
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-12">
                        <div class="d-flex flex-row align-items-center mt-3 p-2 bg-white rounded"><button @click="validateProgram" class="btn btn-primary btn-block btn-lg ml-2 pay-button" type="button">Next</button></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ======= Cart Page Section End======= -->
        <!-- ======= Donor Information Form Section Start ======= -->
        <section v-cloak v-if="currentStep == 'donorDetails'">
            <div class="container">
                <!--Donor Information Form Start-->
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="hidden-xs" for="last_name">First Name</label>
                            <input type="text" v-model="cart.person.first_name" placeholder="First Name" class="form-control" id="first_name" required>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="hidden-xs" for="last_name">Last Name</label>
                            <input type="text" v-model="cart.person.last_name" placeholder="Last Name" class="form-control" id="last_name" required>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="hidden-xs" for="email">Email</label>
                            <input type="email" v-model="cart.person.email" placeholder="Email" class="form-control" id="email" required>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group form-contact-number">
                            <label class="hidden-xs btn-block">Contact Number</label>
                            <input type="tel" v-model="cart.person.phone" placeholder="Phone" class="form-control" id="phone" required>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label class="hidden-xs" for="streetAddress">Street Address</label>
                            <input type="text" v-model="cart.person.address" placeholder="Street Address" class="form-control" id="streetAddress" required>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="hidden-xs" for="city">City</label>
                            <input type="text" v-model="cart.person.city" placeholder="City" class="form-control" id="city" required>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group form-country">
                            <label class="hidden-xs">Country</label>
                            <div class="lang-dropdown">
                                <div class="flag-box">
                                    <span :class="'flag flag-'+cart.person.country.iso"></span>
                                    <span class="text">{{cart.person.country.nicename}}</span>
                                </div>
                                <div class="lang-dropdown-content">
                                    <ul>
                                        <li>
                                            <input v-model="searchCountry" name="searchCountry" type="text" class="form-control form-control-sm" placeholder="Find your country">
                                        </li>
                                        <li v-for="country in countries" @click="onFlagChange( country )">
                                            <i :class="'flag flag-'+country.iso" ></i>
                                            <span>{{ country.nicename }}</span>
                                            <span @click="onFlagChange(country)">{{ country.iso }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label class="hidden-xs" for="">Message</label>
                            <textarea v-model="cart.person.message" style="min-height: 120px" placeholder="Enter your message here..." class="form-control" id="message"></textarea>
                        </div>
                    </div>
                </div>
                <!--Donor Information Form End-->
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <table class="table">
                            <thead>
                            <tr class="text-center">
                                <th scope="col">#</th>
                                <th scope="col">Title</th>
                                <th scope="col">Qty./Child/Student</th>
                                <th scope="col">Months</th>
                                <th scope="col">Amount PKR</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="cartItem, index in cartItems">
                                <th scope="row">{{ index + 1 }}</th>
                                <td>{{ cartItem.name }}</td>
                                <td class="text-center">{{ formatNumber(cartItem.qty) }}</td>
                                <td class="text-center"> <span v-if="cartItem.enable_monthly">{{ formatNumber(cartItem.months) }} </span></td>
                                <td class="text-center">{{ formatNumber(cartItem.amount) }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Total</th>
                                <td colspan="2"></td>
                                <td></td>
                                <td class="text-center"> <span>{{ formatNumber(total) }}</span></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-2 col-md-2 col-sm-12 offset-lg-7  offset-md-7">
                        <div class="d-flex flex-row align-items-center mt-3 p-2 bg-white rounded">
                            <button @click="currentStep='cart'" class="btn btn-primary btn-block btn-lg ml-2 pay-button" type="button">Previous</button>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-12">
                        <div class="d-flex flex-row align-items-center mt-3 p-2 bg-white rounded">
                            <button @click="validateDonor" class="btn btn-success btn-block btn-lg ml-2 pay-button" type="button">Pay by Card</button>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </div>
</template>

<script>
export default {
    data () {
        return {
            showAddNamesModal:false,
            currentStep: "cart",
            addNamesIndex: 0,
            programs: [],
            cart:{
                trx:null,
                items:null,
                mcb:{
                    order:{},
                    success_indicator: null,
                    session_id:''
                },
                person:{
                    first_name:null,
                    last_name:null,
                    email:null,
                    address:null,
                    city:null,
                    message:null,
                    phone:null,
                    country:{
                        iso:'',
                        name:''
                    }
                }
            },
            errors: [],
            //countries:[],
            allCountries:[],
            searchCountry:'',
            menuSelected: '',
        }
    },
    mounted(){
        this.load();

    },
    methods: {
        load(){
            for(let i=0; i< programs.length;i++){
                programs[i]['amount'] = 0;
                programs[i]['qty'] = 0;
                programs[i]['months'] = 0;
                programs[i]['icon'] = icon_path + programs[i]['icon'];
                this.programs.push(programs[i])
            }
            this.loadCountries();
        },
        isValidEmail(mail) {
            if (/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(mail))
                return true
            return false
        },
        showDonorForm(){
            if(this.validateProgram){

            }
        },
        validateProgram(){
            this.errors = [];
            console.log('Total:' + this.total)
            if(this.total<=0) {
                this.errors.push('Please select a program to continue!')
            }
            if(this.errors.length > 0){
                return false;
            }
            this.currentStep='donorDetails'
        },
        validateDonor(){
            this.errors = [];
            if(!this.cart.person.first_name) {
                this.errors.push('First name is required!')
            }
            if(!this.cart.person.last_name) {
                this.errors.push('Last name is required!')
            }
            if(!this.cart.person.email) {
                this.errors.push('Email is required!')
            }
            if(!this.isValidEmail(this.cart.person.email)) {
                this.errors.push('Email is not valid!')
            }
            if(!this.cart.person.address) {
                this.errors.push('Address is required!')
            }
            if(!this.cart.person.city) {
                this.errors.push('City is required!')
            }
            if(!this.cart.person.phone) {
                this.errors.push('Phone is required!')
            }
            if(!this.cart.person.country.iso) {
                this.errors.push('Country is required!')
            }
            if(this.errors.length > 0){
                return false;
            }
            this.showCheckout();
        },
        formatNumber(num) {
            return num.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,')
        },
        updateAmount(id){
            let programIndex = this.programs.findIndex((program) => id === program.id)
            if(this.programs[programIndex].qty == '' || isNaN(this.programs[programIndex].qty))
            this.programs[programIndex].qty = 0;
            if(this.programs[programIndex].enable_monthly === 1) {
                this.programs[programIndex].amount =  parseInt(this.programs[programIndex].price) * parseFloat(this.programs[programIndex].factor) * parseInt(this.programs[programIndex].qty) * parseInt(this.programs[programIndex].months);
            } else if(this.programs[programIndex].price > 0) {
                this.programs[programIndex].amount =  parseInt(this.programs[programIndex].price) * parseFloat(this.programs[programIndex].factor) * parseInt(this.programs[programIndex].qty)
            } else {
                this.programs[programIndex].amount =  parseInt(this.programs[programIndex].qty) * parseFloat(this.programs[programIndex].factor);
            }


        },
        async loadCountries(){
            const self = this;
            await axios.get('/assets/country/countries.json')
                .then(function (response) {
                    // handle success
                    self.allCountries = response.data.countries;
                    self.getCountry()
                    //console.log(JSON.stringify(self.countries));
                })
                .catch(function (error) {
                    // handle error
                    console.log(error);
                })
        },
        async getCountry(){
            const self = this;
            await axios.get('https://freegeoip.app/json/')
                .then(function (response){
                    var country_code = response.data.country_code.toLowerCase();
                    //console.log(JSON.stringify(country_code))
                    //console.log(JSON.stringify(self.allCountries))
                    var found = {};
                    self.cart.person.country =  self.allCountries.find( function(country) {
                        //console.log(country.iso +'=='+ country_code,country.iso == country_code);
                        return country.iso == country_code;
                    });
                    //console.log('found' + JSON.stringify(found));
                }).catch(function (error) {
                    // handle error
                    console.log(error);
                })
        },
        onFlagChange(country){
            this.cart.person.country = country;
            //console.log('selected country:' + JSON.stringify(country));
        },
        setPersonCountry(country){
            //console.log('selected country is: ' + JSON.stringify(country));
        },
        async showCheckout(){
            const self = this;
            //console.log(URL_ORDER_CREATE + self.total)
            self.cart.items = self.cartItems;
            const data = {cart:self.cart};
            await axios.post(URL_ORDER_CREATE,data)
                .then(async function (response) {
                    self.cart.trx = response.data.mcb.order.id;
                    self.cart.mcb = response.data.mcb;
                    self.cart.items = self.cartItems
                    cart = self.cart;
                    console.log('E2.1:',response.data)
                    Checkout.configure({
                        merchant: '839810228376',
                        order: {
                            amount: self.total,
                            currency: 'PKR',
                            description: self.description,
                            id: self.cart.mcb.order.id
                        },
                        session: {
                            id: self.cart.mcb.session_id
                        },
                        interaction: {
                            //operation: 'AUTHORIZE', // set this field to 'PURCHASE' for Hosted Checkout to perform a Pay Operation.
                            operation: 'PURCHASE', // set this field to 'PURCHASE' for Hosted Checkout to perform a Pay Operation.
                            merchant: {
                                name: 'Alkhidmat Foundation Pakistan',
                                address: {
                                    line1: 'Mansura',
                                    line2: 'Multan Road Lahore'
                                }
                            },
                            displayControl: {
                                billingAddress  : 'HIDE',
                                customerEmail   : 'HIDE',
                                orderSummary    : 'HIDE',
                                shipping        : 'HIDE'
                            }
                        }
                    });
                    Checkout.showLightbox();
                    //Checkout.showPaymentPage();
                })
                .catch(function (error) {
                    // handle error
                    console.log('1.1', error);
                })

        }
    },

    computed:{
        total(){
            let total = 0;
            for(let i=0; i< this.programs.length;i++){
                if(this.programs[i].enable_monthly)
                    total += parseInt(this.programs[i].price) * parseFloat(this.programs[i].factor) * parseInt(this.programs[i].qty) * parseInt(this.programs[i].months);
                else if(this.programs[i].price > 0)
                    total += parseInt(this.programs[i].price)* parseFloat(this.programs[i].factor) * parseInt(this.programs[i].qty);
                else
                    total += parseInt(this.programs[i].qty) * parseFloat(this.programs[i].factor);
            }
            return total;
        },
        totalFormatted(){
            return this.formatNumber(this.total)
        },
        cartItems(){
            let items = [];
            for(let i =0; i<this.programs.length; i++){
                if(this.programs[i].qty > 0){
                    items.push(this.programs[i])
                }
            }
            return items;
        },
        description(){
            let cartItems = this.cartItems
            let desc = ''
            for(let i=0; i<cartItems.length; i++){
                desc += cartItems[i].name + '<br>'
            }
            return desc
        },
        purpose(){
            const self = this;
            const cartItems = this.cartItems
            let purpose = '<table class="table">\n' +
                '                            <thead>\n' +
                '                            <tr class="text-center">\n' +
                '                                <th scope="col">#</th>\n' +
                '                                <th scope="col">Title</th>\n' +
                '                                <th scope="col">Qty./Child/Student</th>\n' +
                '                                <th scope="col">Months</th>\n' +
                '                                <th scope="col">Amount PKR</th>\n' +
                '                            </tr>\n' +
                '                            </thead>\n' +
                '                            <tbody>\n'

            for(let i=0; i<cartItems.length; i++){
                var names = '';
                let cartItem = cartItems[i]
                //purpose += '<b>' + this.cart.items[i].program_name + '</b><br>';
                purpose += '                     <tr">\n' +
                    '                                <th scope="row">' + i +'</th>\n' +
                    '                                <td>' + cartItem.name + '</td>\n' +
                    '                                <td>' + cartItem.qty + '</td>\n' +
                    '                                <td class="text-center">{{ cartItem.qty }}</td>\n'
                if(cartItem.enable_monthly){
                    purpose += '                                <td class="text-center"> <span>' + cartItem.months + '</span></td>\n'
                }
                purpose += '                                <td>' + cartItem.amount + '</td>\n' +
                    '                            </tr>\n'

            }
            purpose += '                            <tr>\n' +
                '                                <th scope="row">Total</th>\n' +
                '                                <td colspan="2"></td>\n' +
                '                                <td></td>\n' +
                '                                <td class="text-center"> <span>' + this.total + '</span></td>\n' +
                '                            </tr>\n' +
                '                            </tbody>\n' +
                '                        </table>'
            return purpose;
        },
        countries: function () {
            const self = this;
            return self.allCountries.filter((country) =>  country.nicename.toLowerCase().indexOf(self.searchCountry.toLowerCase() ) === 0 );

        }
    }
}
</script>
