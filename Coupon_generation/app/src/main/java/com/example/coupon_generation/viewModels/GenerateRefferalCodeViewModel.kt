package com.example.coupon_generation.viewModels

import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import androidx.lifecycle.ViewModel
import androidx.lifecycle.ViewModelProvider
import androidx.lifecycle.viewModelScope
import com.example.coupon_generation.repos.GenerateRefferalCodeRepo
import com.example.coupon_generation.repos.SignupRepo
import com.example.coupon_generation.responses.GetRefferalCodeResponse
import kotlinx.coroutines.launch
import retrofit2.Response

class GenerateRefferalCodeViewModel(val repo: GenerateRefferalCodeRepo) : ViewModel() {
    private val _getRefferalCodeResults = MutableLiveData<Response<GetRefferalCodeResponse>>()
    val getRefferalCodeResults: LiveData<Response<GetRefferalCodeResponse>> get() = _getRefferalCodeResults


    private val _getRefferalCodeError = MutableLiveData<Throwable>()
    val getRefferalCodeError: LiveData<Throwable> get() = _getRefferalCodeError


    fun generateRefferalCode() {
        viewModelScope.launch {
            try {
                val response = repo.generateCode()
                if (response.isSuccessful) {

                    _getRefferalCodeResults.value = response
                } else {
                    _getRefferalCodeError.value =
                        Throwable("Error:${response.code()} ${response.message()}")
                }


            } catch (e: Exception) {
                _getRefferalCodeError.value = e
            }
        }
    }


}

class GenerateRefferalCodeViewModelFactory(private val repo: GenerateRefferalCodeRepo) : ViewModelProvider.Factory {
    @Suppress("UNCHECKED_CAST")
    override fun <T : ViewModel> create(modelClass: Class<T>): T {
        if (modelClass.isAssignableFrom(GenerateRefferalCodeViewModel::class.java)) {
            return GenerateRefferalCodeViewModel(repo) as T
        }
        throw IllegalArgumentException("Unknown ViewModel class")
    }
}