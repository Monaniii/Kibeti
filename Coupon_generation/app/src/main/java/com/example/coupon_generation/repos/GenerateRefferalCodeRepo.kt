package com.example.coupon_generation.repos

import com.example.coupon_generation.responses.GetRefferalCodeResponse
import com.example.coupon_generation.retrofit_package.RetrofitClient
import retrofit2.Response

class GenerateRefferalCodeRepo {
    val retrofit = RetrofitClient.apiService
    suspend fun generateCode(): Response<GetRefferalCodeResponse>{
        return retrofit.generateRefferalCode()
    }
}