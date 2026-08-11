package com.callsync.app
import org.junit.Assert.*;import org.junit.Test
class PhoneNormalizerTest{@Test fun forms(){listOf("09121234567","+989121234567","00989121234567","989121234567","9121234567","۰۹۱۲ ۱۲۳ ۴۵۶۷","(0912) 123-4567","tel:+98 912.123.4567","٠٩١٢١٢٣٤٥٦٧").forEach{assertEquals("+989121234567",PhoneNormalizer.normalize(it))}}@Test fun rejects(){listOf("02112345678","Private","","+12025550123","*123#","09121234567,123").forEach{assertNull(PhoneNormalizer.normalize(it))}}}
