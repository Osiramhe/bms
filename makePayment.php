
<script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>

<script type="text/javascript" src="crypto-js.js"></script>
<script>


    //KUDA API START

    $.ajax({
        url: 'https://kuda-openapi.kuda.com/v2/Account/GetToken',
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        data: JSON.stringify({
            email: 'you@example.com',
            apiKey: "YOUR_KUDA_API_KEY" // Replace with your actual API key
        }),
        success: function(response) {
            // Handle the successful API response\

            // Random number generator
            function generateRandomNumbers(count) {
                var numbers = [];
                for (var i = 0; i < count; i++) {
                    numbers.push(Math.floor(Math.random() * 100)); // Adjust the range as needed
                }
                return numbers;
            }
            var randomNumbers = generateRandomNumbers(7);
            // End of Random Number generator

            
            var accessToken = response;
            $.ajax({
                url: 'https://kuda-openapi.kuda.com/v2.1', // Replace with your API endpoint URL
                method: 'POST', // Change to the appropriate HTTP method (GET, POST, etc.)
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'Authorization': 'Bearer ' + accessToken
                },
                data: JSON.stringify(
                    {
                        "serviceType": "BANK_LIST",
                        "requestRef": ''+Math.floor(Math.random() * 1000000)
                    }
                )
                ,
                success: function(response) {
                    // Handle the successful API response
                    const typedString = getBank;

                    // Convert the typed string to lowercase
                    const lowerCaseTypedString = typedString.toLowerCase();
                    console.log(lowerCaseTypedString);
                    // Check if the lowercase typed string is contained in any of the bank names
                    const isSimilar = response.data.banks.some(bank => bank.bankName.toLowerCase().includes(lowerCaseTypedString.trim()));

                    // If it is similar, return the bank code
                    if (isSimilar) {
                        const bank = response.data.banks.find(bank => bank.bankName.toLowerCase().includes(lowerCaseTypedString.trim()));
                        // return bank.bankCode;
                        // console.log(bank.bankCode);
                        const bankCode = bank.bankCode;
                        // console.log(bankCode);
                        $.ajax({
                            url: 'https://kuda-openapi.kuda.com/v2.1', // Replace with your API endpoint URL
                            method: 'POST', // Change to the appropriate HTTP method (GET, POST, etc.)
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'Authorization': 'Bearer ' + accessToken
                            },
                            data: JSON.stringify(
                                {
                                    "serviceType": "BULK_NAME_ENQUIRY",
                                    "requestRef": ''+Math.floor(Math.random() * 1000000),
                                    "Data": [
                                        {
                                            "AccountNumber": ''+getAccNum,
                                            "BankCode": ''+bankCode
                                        }
                                    ]
                                }
                            ),
                            success: function(response) {
                                console.log(response);
                                // Handle the successful API response
                                //Check if the account number and bank code returned successful value
                                if(response.message === 'Request successful.'){
                                    //Check if the record is found
                                    if(response.data.beneficiaries[0].responseMessage === 'Request successful.'){
                                        // console.log(response.data.beneficiaries[0].accountName);
                                        //function to handle the similarity between the names
                                        function calculateStringSimilarity(str1, str2) {
                                            // Convert the strings to lowercase.
                                            str1 = str1.toLowerCase();
                                            str2 = str2.toLowerCase();

                                            // Create a set of all the characters in the first string.
                                            const charSet1 = new Set(str1.split(""));

                                            // Create a set of all the characters in the second string.
                                            const charSet2 = new Set(str2.split(""));

                                            // Calculate the intersection of the two sets.
                                            const intersection = new Set([...charSet1].filter(char => charSet2.has(char)));

                                            // Calculate the union of the two sets.
                                            const union = new Set([...charSet1, ...charSet2]);

                                            // Calculate the similarity score.
                                            const similarityScore = intersection.size / union.size;

                                            return similarityScore;
                                        }

                                        const str1 = response.data.beneficiaries[0].accountName;
                                        const str2 = getAccName;

                                        const similarityScore = calculateStringSimilarity(str1, str2);// 0 is no similarity and 1 is perfect similarity


                                        // if (similarityScore > 0.4){
                                        if (similarityScore == 2){
                                            console.log(similarityScore); 
                                            //Make the BULK API call
                                            $.ajax({
                                                url: 'https://kuda-openapi.kuda.com/v2.1/hdi', // Replace with your API endpoint URL
                                                method: 'POST', // Change to the appropriate HTTP method (GET, POST, etc.)
                                                headers: {
                                                    'Accept': 'application/json',
                                                    'Content-Type': 'application/json',
                                                    'Authorization': 'Bearer ' + accessToken
                                                },
                                                data: JSON.stringify(
                                                    {
                                                        "serviceType": "MAIN_ACCOUNT_BULK_PAYMENT",
                                                        "requestRef": 'bms-'+Math.floor(Math.random() * 1000000),
                                                        "data": {
                                                            "ClientAccountNumber": "0000000000",
                                                            "TrackingReference": 123456,
                                                            "TotalAmount": parseInt(getAmount),
                                                            "NotificationEmail": "you@example.com",
                                                            "narration": "Test API",
                                                            "BeneficiaryPaymentData": [
                                                                {
                                                                    "accountNumber": ""+getAccNum,
                                                                    "AmountInKobo": parseInt(getAmount),
                                                                    "FeeAmountInKobo": 10,
                                                                    "DestinationAccountName": response.data.beneficiaries[0].accountName,
                                                                    "bankCode": ''+bankCode,
                                                                    "Narration": "BMS",
                                                                    "nameEnquirySessionId": ""+response.data.beneficiaries[0].nameEnquirySessionId
                                                                }
                                                            ]
                                                        }
                                                    }
                                                ),
                                                success: function(response) {
                                                    console.log(response);
                                                    // Handle the successful API response
                                                    if (response.message === 'Request successful.'){
                                                        const requestReference = response.requestReference;
                                                        const responseCode = response.responseCode;
                                                        $.ajax({
                                                            url: 'https://kuda-openapi.kuda.com/v2.1', // Replace with your API endpoint URL
                                                            method: 'POST', // Change to the appropriate HTTP method (GET, POST, etc.)
                                                            headers: {
                                                                'Accept': 'application/json',
                                                                'Content-Type': 'application/json',
                                                                'Authorization': 'Bearer ' + accessToken
                                                            },
                                                            data: JSON.stringify(
                                                                {
                                                                    "serviceType": "BULK_PAYMENT_TSQ",
                                                                    "requestRef": requestReference
                                                                }
                                                            ),
                                                            success: function(response) {
                                                                // Handle the successful API response
                                                                console.log(response);
                                                                $("#status"+inc).html(response.data.beneficiaries[0].status);
                                                                if(response.message === 'Request successful.'){
                                                                    $.ajax({
                                                                        url: burl + '/sapi/v1/c2c/orderMatch/markOrderAsPaid/hide' + '?' + dataQueryString + '&signature=' + signature,
                                                                        method: 'POST',
                                                                        headers: {
                                                                            'X-MBX-APIKEY': keys['akey'],
                                                                            'clientType': 'Personal',
                                                                            'x-user-id': 'YOUR_BINANCE_USER_ID',
                                                                            'Content-Type': 'application/json'
                                                                        },
                                                                        data: JSON.stringify({
                                                                            'orderNumber': ''+getOrderNum
                                                                        }),
                                                                        contentType: 'application/json',
                                                                        success: function(response) {
                                                                            console.log(response);
                                                                        },
                                                                        error: function(xhr, status, error) {
                                                                            // Handle the API request error
                                                                            console.log('Error:', error);
                                                                        }
                                                                    });
                                                                }
                                                            },
                                                            error: function(xhr, status, error) {
                                                                // Handle the API request error
                                                                console.log('Error:', error);
                                                            }
                                                        });
                                                    }
                                                },
                                                error: function(xhr, status, error) {
                                                    // Handle the API request error
                                                    console.log('Error:', error);
                                                }
                                            });

                                        }



                                    }
                                }
                                // console.log(response);

                            },
                            error: function(xhr, status, error) {
                                // Handle the API request error
                                console.log('Error:', error);
                            }
                        });

                    }
                    
                },
                error: function(xhr, status, error) {
                    // Handle the API request error
                    console.log('Error:', error);
                }
            });
        
        },
        error: function(xhr, status, error) {
            // Handle the API request error
            console.log('Error:', error);
        }
        
    });

    //KUDA API END

</script>
<?php
$myVar = json_decode($myVar);
echo $myVar;

