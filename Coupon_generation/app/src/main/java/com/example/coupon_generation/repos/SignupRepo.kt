package com.example.coupon_generation.repos

import com.example.coupon_generation.request_bodies.SignupRequestBody
import com.example.coupon_generation.responses.SignUpResponse
import com.example.coupon_generation.retrofit_package.RetrofitClient
import retrofit2.Response

class SignupRepo(private val name: String, private val email : String, private val  password: String) {
   private val retrofit = RetrofitClient.apiService
    suspend fun signup(): Response<SignUpResponse>{
        val requestBody = SignupRequestBody(name, email, password)
        return retrofit.signup(requestBody)
    }

}