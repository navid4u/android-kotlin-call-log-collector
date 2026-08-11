package com.callsync.app
import org.junit.Assert.*;import org.junit.Test
class PhoneNormalizerTest{@Test fun forms(){listOf("09121234567","+989121234567","00989121234567","۰۹۱۲ ۱۲۳ ۴۵۶۷").forEach{assertEquals("+989121234567",PhoneNormalizer.normalize(it))}}@Test fun rejects(){listOf("02112345678","Private","").forEach{assertNull(PhoneNormalizer.normalize(it))}}}
