package com.example.coupon_generation.viewModels

import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import androidx.lifecycle.ViewModel
import androidx.lifecycle.ViewModelProvider
import androidx.lifecycle.viewModelScope
import com.example.coupon_generation.repos.LoginRepo
import com.example.coupon_generation.repos.SignupRepo
import com.example.coupon_generation.responses.LoginResponse
import kotlinx.coroutines.launch
import retrofit2.Response

class LoginViewModel(val repo : LoginRepo): ViewModel() {

    private val _loginresult = MutableLiveData<Response<LoginResponse>>()
    val loginResult : LiveData<Response<LoginResponse>> get() = _loginresult


    private val _loginrErrror = MutableLiveData<Throwable>()
    val loginError : LiveData<Throwable> get() = _loginrErrror


    fun login(){
        viewModelScope.launch {
            try {
                val response = repo.login()
                if (response.isSuccessful){
                    _loginresult.value = response
                }else{
                    _loginrErrror.value = Throwable("Error: ${response.code()}, ${response.message()}")
                }
            }catch (e:Exception){
                _loginrErrror.value = e
            }
        }
    }

}class LoginViewModelFactory(private val repo: LoginRepo) : ViewModelProvider.Factory {
    @Suppress("UNCHECKED_CAST")
    override fun <T : ViewModel> create(modelClass: Class<T>): T {
        if (modelClass.isAssignableFrom(LoginViewModel::class.java)) {
            return LoginViewModel(repo) as T
        }
        throw IllegalArgumentException("Unknown ViewModel class")
    }
}