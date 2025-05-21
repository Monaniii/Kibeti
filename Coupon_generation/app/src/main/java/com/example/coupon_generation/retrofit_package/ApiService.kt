package com.example.coupon_generation.retrofit_package

import com.example.coupon_generation.request_bodies.LoginRequestBody
import com.example.coupon_generation.request_bodies.SignupRequestBody
import com.example.coupon_generation.responses.FetchRefferalCodeResponse
import com.example.coupon_generation.responses.GetRefferalCodeResponse
import com.example.coupon_generation.responses.LoginResponse
import com.example.coupon_generation.responses.SignUpResponse
import retrofit2.Response
import retrofit2.Retrofit
import retrofit2.http.Body
import retrofit2.http.GET
import retrofit2.http.POST

interface ApiService {
@POST("/signup")
suspend fun signup(@Body signupRequestBody: SignupRequestBody): Response<SignUpResponse>

@POST("login")
suspend fun login(@Body loginRequestBody: LoginRequestBody) : Response<LoginResponse>


@POST("generate-referral-code")
suspend fun generateRefferalCode(): Response <GetRefferalCodeResponse>

@GET("my-referral-code")
suspend fun fetchRefferalCode(): Response<FetchRefferalCodeResponse>

}