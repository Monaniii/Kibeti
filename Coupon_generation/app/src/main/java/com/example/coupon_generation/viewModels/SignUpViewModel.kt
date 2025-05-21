package com.example.coupon_generation.viewModels

import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import androidx.lifecycle.ViewModel
import androidx.lifecycle.ViewModelProvider
import com.example.coupon_generation.repos.SignupRepo
import com.example.coupon_generation.responses.SignUpResponse
import retrofit2.Response
import androidx.lifecycle.viewModelScope
import kotlinx.coroutines.launch


class SignUpViewModel(val repo : SignupRepo): ViewModel() {
    private val _signUpResult = MutableLiveData<Response<SignUpResponse>>()
    val signUpResult : LiveData<Response<SignUpResponse>> get() = _signUpResult


    private val _signUpError = MutableLiveData<Throwable>()
    val signUpError : LiveData<Throwable> get() = _signUpError



    fun signup(){
        viewModelScope.launch {
            try {
                val response = repo.signup()
                if(response.isSuccessful){
                    _signUpResult.value = response
                }else {
                    _signUpError.value = Throwable("Error: ${response.code()}, ${response.message()}")
                }
            }catch (e: Exception){
                _signUpError.value = e

            }
        }
    }

}

class SignUpViewModelFactory(private val repo: SignupRepo) : ViewModelProvider.Factory {
    @Suppress("UNCHECKED_CAST")
    override fun <T : ViewModel> create(modelClass: Class<T>): T {
        if (modelClass.isAssignableFrom(SignUpViewModel::class.java)) {
            return SignUpViewModel(repo) as T
        }
        throw IllegalArgumentException("Unknown ViewModel class")
    }
}