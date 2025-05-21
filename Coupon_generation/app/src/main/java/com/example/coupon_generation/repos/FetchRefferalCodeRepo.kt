package com.example.coupon_generation.repos

import com.example.coupon_generation.responses.FetchRefferalCodeResponse
import com.example.coupon_generation.retrofit_package.RetrofitClient
import retrofit2.Response

class FetchRefferalCodeRepo {
    val retrofit = RetrofitClient.apiService
    suspend fun fetchRefferalCode() : Response<FetchRefferalCodeResponse>{
        return  retrofit.fetchRefferalCode()
    }
}